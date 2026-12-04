<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function placeOrder(User $user, Product $product, int $qty): Order
    {
        return app(StockService::class)->placeOrder($user, [$product->id => $qty]);
    }

    public function test_placing_an_order_takes_items_out_of_stock_and_records_a_movement(): void
    {
        $employee = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 20, 'price' => 5]);

        $this->actingAs($employee)->post('/orders', [
            'product_ids' => [$product->id],
            'quantities' => [3],
            'name' => 'Front desk',
        ])->assertRedirect();

        $this->assertSame(17, $product->fresh()->quantity);
        $order = Order::first();
        $this->assertSame('pending', $order->status);
        $this->assertEquals(15, $order->total_amount);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id, 'order_id' => $order->id, 'type' => 'out', 'quantity' => -3, 'stock_after' => 17,
        ]);
    }

    public function test_an_order_larger_than_stock_is_refused_and_nothing_changes(): void
    {
        $employee = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 2]);

        $this->actingAs($employee)->post('/orders', [
            'product_ids' => [$product->id],
            'quantities' => [5],
        ])->assertSessionHasErrors('order');

        $this->assertSame(2, $product->fresh()->quantity);
        $this->assertSame(0, Order::count());
        $this->assertSame(0, StockMovement::count());
    }

    public function test_duplicate_lines_for_one_product_cannot_oversell(): void
    {
        $employee = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 5]);

        $this->actingAs($employee)->post('/orders', [
            'product_ids' => [$product->id, $product->id],
            'quantities' => [3, 3],
        ])->assertSessionHasErrors('order');

        $this->assertSame(5, $product->fresh()->quantity);
    }

    public function test_the_conditional_decrement_never_lets_stock_go_negative(): void
    {
        // Simulates a second request having taken the stock after this one read it.
        $user = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 4]);

        $this->placeOrder($user, $product, 4);

        $this->expectException(\App\Exceptions\InsufficientStockException::class);
        try {
            $this->placeOrder($user, $product, 1);
        } finally {
            $this->assertSame(0, $product->fresh()->quantity);
        }
    }

    public function test_admin_follows_the_allowed_status_path(): void
    {
        $admin = User::factory()->admin()->create();
        $order = $this->placeOrder($admin, Product::factory()->create(['quantity' => 10]), 2);

        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'processing'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'completed'])->assertSessionHasNoErrors();

        $this->assertSame('completed', $order->fresh()->status);
    }

    public function test_pending_cannot_jump_straight_to_completed(): void
    {
        $admin = User::factory()->admin()->create();
        $order = $this->placeOrder($admin, Product::factory()->create(['quantity' => 10]), 2);

        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'completed'])->assertSessionHasErrors('status');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_cancelled_is_final_so_stock_is_restored_only_once(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $order = $this->placeOrder($admin, $product, 4);

        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'cancelled']);
        $this->assertSame(10, $product->fresh()->quantity);

        // The old bug: cancelled -> pending -> cancelled restored the stock twice.
        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'pending'])->assertSessionHasErrors('status');
        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'cancelled'])->assertSessionHasErrors('status');

        $this->assertSame(10, $product->fresh()->quantity);
        $this->assertSame(1, StockMovement::where('type', 'in')->where('order_id', $order->id)->count());
    }

    public function test_completed_orders_cannot_be_cancelled(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $order = $this->placeOrder($admin, $product, 4);
        $order->update(['status' => 'completed']);

        $this->actingAs($admin)->patch("/orders/{$order->id}", ['status' => 'cancelled'])->assertSessionHasErrors('status');

        $this->assertSame(6, $product->fresh()->quantity);
    }

    public function test_employee_cannot_change_status_of_their_own_order(): void
    {
        $employee = User::factory()->create();
        $order = $this->placeOrder($employee, Product::factory()->create(['quantity' => 10]), 1);

        foreach (['processing', 'completed'] as $status) {
            $this->actingAs($employee)->patch("/orders/{$order->id}", ['status' => $status])->assertForbidden();
        }

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_employee_may_cancel_their_own_pending_order(): void
    {
        $employee = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $order = $this->placeOrder($employee, $product, 3);

        $this->actingAs($employee)->patch("/orders/{$order->id}", ['status' => 'cancelled'])->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->quantity);
    }

    public function test_employee_cannot_cancel_a_processing_order_or_someone_elses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);

        $mine = $this->placeOrder($owner, $product, 1);
        $mine->update(['status' => 'processing']);
        $theirs = $this->placeOrder($other, $product, 1);

        $this->actingAs($owner)->patch("/orders/{$mine->id}", ['status' => 'cancelled'])->assertForbidden();
        $this->actingAs($owner)->patch("/orders/{$theirs->id}", ['status' => 'cancelled'])->assertForbidden();
    }

    public function test_employees_only_see_their_own_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $theirs = $this->placeOrder($other, $product, 1);

        $this->actingAs($owner)->get("/orders/{$theirs->id}")->assertForbidden();
        $this->actingAs($owner)->get("/orders/{$theirs->id}/purchase-order")->assertForbidden();
    }

    public function test_deleting_a_completed_order_does_not_restock(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $order = $this->placeOrder($admin, $product, 4);
        $order->update(['status' => 'completed']);

        $this->actingAs($admin)->delete("/orders/{$order->id}")->assertRedirect('/orders');

        $this->assertModelMissing($order);
        $this->assertSame(6, $product->fresh()->quantity);
    }

    public function test_deleting_a_pending_order_returns_its_items(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 10]);
        $order = $this->placeOrder($admin, $product, 4);

        $this->actingAs($admin)->delete("/orders/{$order->id}");

        $this->assertSame(10, $product->fresh()->quantity);
    }

    public function test_employees_cannot_delete_orders(): void
    {
        $employee = User::factory()->create();
        $order = $this->placeOrder($employee, Product::factory()->create(['quantity' => 10]), 1);

        $this->actingAs($employee)->delete("/orders/{$order->id}")->assertRedirect('/dashboard');

        $this->assertModelExists($order);
    }
}
