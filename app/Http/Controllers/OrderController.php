<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class OrderController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    /** Admins see every order; employees see their own. */
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');

        $orders = Order::with('user')->withCount('items')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'status' => $status,
            'title' => $user->isAdmin() ? 'Orders' : 'My orders',
        ]);
    }

    public function myOrders(Request $request)
    {
        $orders = Order::with('user')->withCount('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('orders.index', ['orders' => $orders, 'status' => null, 'title' => 'My orders']);
    }

    public function create()
    {
        $products = Product::available()->with('category')->orderBy('name')->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_ids' => ['required', 'array', 'min:1', 'max:100'],
            'product_ids.*' => ['required', 'integer', 'exists:products,id'],
            'quantities' => ['required', 'array', 'size:' . count((array) $request->input('product_ids'))],
            'quantities.*' => ['required', 'integer', 'min:1', 'max:100000'],
            'name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $lines = [];
        foreach (array_values($data['product_ids']) as $i => $productId) {
            $lines[$productId] = ($lines[$productId] ?? 0) + (int) array_values($data['quantities'])[$i];
        }

        try {
            $order = $this->stock->placeOrder($request->user(), $lines, $data['name'] ?? null, $data['notes'] ?? null);
        } catch (InsufficientStockException $e) {
            return back()->withErrors(['order' => $e->getMessage()])->withInput();
        } catch (Throwable $e) {
            Log::error('Order creation failed', ['user_id' => $request->user()->id, 'error' => $e->getMessage()]);

            return back()->withErrors(['order' => 'The order could not be saved. Please try again.'])->withInput();
        }

        Log::info('Order created', ['order_id' => $order->id, 'user_id' => $order->user_id, 'total' => $order->total_amount]);
        Notification::log(
            'New order',
            sprintf('%s placed "%s" for $%s', $request->user()->name, $order->getDisplayName(), number_format((float) $order->total_amount, 2)),
            'success',
            route('orders.show', $order, false)
        );

        return redirect()->route('orders.show', $order)->with('success', 'Order created.');
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeView($request, $order);

        $order->load(['user', 'items.product']);

        return view('orders.show', [
            'order' => $order,
            'allowedStatuses' => $this->allowedStatusesFor($request, $order),
        ]);
    }

    /**
     * Change the order status. Only admins may do this, except that the person
     * who placed an order may cancel it while it is still pending.
     */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        // Employees may only cancel their own pending order. Admins are limited
        // by the transition rules, which the service enforces.
        if (! $request->user()->isAdmin()
            && ! in_array($data['status'], $this->allowedStatusesFor($request, $order), true)) {
            abort(403, 'You are not allowed to change the status of this order.');
        }

        $oldStatus = $order->status;

        try {
            $order = $this->stock->changeStatus($order, $data['status'], $request->user());
        } catch (InvalidStatusTransitionException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        } catch (Throwable $e) {
            Log::error('Order status change failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            return back()->withErrors(['status' => 'The status could not be changed. Please try again.']);
        }

        Log::info('Order status changed', ['order_id' => $order->id, 'from' => $oldStatus, 'to' => $order->status, 'by' => $request->user()->id]);
        Notification::log(
            'Order ' . $order->status,
            sprintf('"%s" moved from %s to %s', $order->getDisplayName(), $oldStatus, $order->status),
            $order->status === Order::CANCELLED ? 'danger' : 'info',
            route('orders.show', $order, false)
        );

        return redirect()->route('orders.show', $order)->with('success', 'Order status updated.');
    }

    public function destroy(Request $request, Order $order)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $name = $order->getDisplayName();

        try {
            $this->stock->deleteOrder($order, $request->user());
        } catch (Throwable $e) {
            Log::error('Order deletion failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            return back()->withErrors(['order' => 'The order could not be deleted. Please try again.']);
        }

        Log::info('Order deleted', ['order_id' => $order->id, 'by' => $request->user()->id]);
        Notification::log('Order deleted', sprintf('"%s" was deleted by %s', $name, $request->user()->name), 'danger');

        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }

    public function generatePurchaseOrder(Request $request, Order $order)
    {
        $this->authorizeView($request, $order);

        if ($order->status !== Order::COMPLETED) {
            return back()->with('error', 'Purchase orders are only available for completed orders.');
        }

        $order->load(['user', 'items.product']);

        try {
            $pdf = Pdf::loadView('orders.pdf.purchase-order', [
                'order' => $order,
                'company' => [
                    'name' => 'ANNISTOCK',
                    'tagline' => 'Inventory management',
                ],
                'generated_at' => now()->format('F d, Y H:i'),
            ])->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'helvetica',
                'defaultPaperSize' => 'a4',
            ]);

            return $pdf->download('purchase-order-' . $order->id . '.pdf');
        } catch (Throwable $e) {
            Log::error('Purchase order PDF failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'The purchase order could not be generated. Please try again.');
        }
    }

    private function authorizeView(Request $request, Order $order): void
    {
        abort_unless($request->user()->isAdmin() || $order->user_id === $request->user()->id, 403);
    }

    /** @return list<string> */
    private function allowedStatusesFor(Request $request, Order $order): array
    {
        if ($request->user()->isAdmin()) {
            return $order->nextStatuses();
        }

        return $order->user_id === $request->user()->id && $order->status === Order::PENDING
            ? [Order::CANCELLED]
            : [];
    }
}
