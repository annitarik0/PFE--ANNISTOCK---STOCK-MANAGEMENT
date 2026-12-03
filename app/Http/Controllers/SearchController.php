<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', $request->query('query', '')));

        return view('search.results', [
            'term' => $term,
            'results' => mb_strlen($term) >= 1 ? $this->results($request, $term, 20) : $this->empty(),
        ]);
    }

    /** Quick results for the search box in the top bar. */
    public function apiSearch(Request $request)
    {
        $term = trim((string) $request->query('q', $request->query('query', '')));

        if (mb_strlen($term) < 2) {
            return response()->json(['results' => []]);
        }

        $r = $this->results($request, $term, 5);

        $items = collect()
            ->merge($r['products']->map(fn ($p) => ['type' => 'Product', 'title' => $p->name, 'meta' => $p->quantity . ' in stock', 'url' => route('products.show', $p)]))
            ->merge($r['categories']->map(fn ($c) => ['type' => 'Category', 'title' => $c->name, 'meta' => $c->products_count . ' products', 'url' => route('categories.show', $c)]))
            ->merge($r['orders']->map(fn ($o) => ['type' => 'Order', 'title' => $o->getDisplayName(), 'meta' => ucfirst($o->status), 'url' => route('orders.show', $o)]))
            ->merge($r['users']->map(fn ($u) => ['type' => 'User', 'title' => $u->name, 'meta' => $u->email, 'url' => route('users.show', $u)]));

        return response()->json(['results' => $items->values()]);
    }

    /** @return array{products: Collection, categories: Collection, orders: Collection, users: Collection} */
    private function results(Request $request, string $term, int $limit): array
    {
        $like = '%' . addcslashes($term, '%_\\') . '%';
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $products = Product::with('category')
            ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->orderBy('name')->limit($limit)->get();

        $categories = $isAdmin
            ? Category::withCount('products')->where('name', 'like', $like)->orderBy('name')->limit($limit)->get()
            : collect();

        $orders = Order::with('user')
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->where(function ($q) use ($like, $term) {
                $q->where('name', 'like', $like)->orWhere('status', 'like', $like);
                if (ctype_digit(ltrim($term, '#'))) {
                    $q->orWhere('id', (int) ltrim($term, '#'));
                }
            })
            ->latest()->limit($limit)->get();

        $users = $isAdmin
            ? User::where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like))->orderBy('name')->limit($limit)->get()
            : collect();

        return compact('products', 'categories', 'orders', 'users');
    }

    private function empty(): array
    {
        return ['products' => collect(), 'categories' => collect(), 'orders' => collect(), 'users' => collect()];
    }
}
