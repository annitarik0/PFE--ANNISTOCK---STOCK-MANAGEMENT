<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_restock_a_product(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 5]);

        $this->actingAs($admin)->post("/products/{$product->id}/stock", [
            'mode' => 'in', 'quantity' => 20, 'reason' => 'Supplier delivery',
        ])->assertRedirect("/products/{$product->id}");

        $this->assertSame(25, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id, 'user_id' => $admin->id, 'type' => 'in', 'quantity' => 20, 'stock_after' => 25, 'reason' => 'Supplier delivery',
        ]);
    }

    public function test_admin_can_adjust_to_a_counted_quantity(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 30]);

        $this->actingAs($admin)->post("/products/{$product->id}/stock", [
            'mode' => 'adjust', 'quantity' => 26, 'reason' => 'Stocktake',
        ]);

        $this->assertSame(26, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'adjust', 'quantity' => -4, 'stock_after' => 26]);
    }

    public function test_restock_rejects_zero_and_adjust_rejects_negative(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 30]);

        $this->actingAs($admin)->post("/products/{$product->id}/stock", ['mode' => 'in', 'quantity' => 0])->assertSessionHasErrors('quantity');
        $this->actingAs($admin)->post("/products/{$product->id}/stock", ['mode' => 'adjust', 'quantity' => -1])->assertSessionHasErrors('quantity');

        $this->assertSame(30, $product->fresh()->quantity);
    }

    public function test_creating_a_product_records_its_opening_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post('/products', [
            'name' => 'Desk lamp', 'price' => 19.9, 'quantity' => 12, 'min_stock' => 5, 'category_id' => $category->id,
        ])->assertSessionHasNoErrors();

        $product = Product::where('name', 'Desk lamp')->first();
        $this->assertSame(5, $product->min_stock);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'in', 'quantity' => 12, 'reason' => 'Opening stock']);
    }

    public function test_editing_a_product_does_not_change_its_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 30]);

        $this->actingAs($admin)->put("/products/{$product->id}", [
            'name' => $product->name, 'price' => 10, 'min_stock' => 3, 'category_id' => $product->category_id, 'quantity' => 999,
        ])->assertSessionHasNoErrors();

        $this->assertSame(30, $product->fresh()->quantity);
    }

    public function test_a_product_used_in_orders_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['quantity' => 30]);
        app(StockService::class)->placeOrder($admin, [$product->id => 1]);

        $this->actingAs($admin)->delete("/products/{$product->id}")->assertSessionHas('error');

        $this->assertModelExists($product);
        $this->assertSame(1, Order::count());
    }

    public function test_low_stock_uses_each_products_own_minimum(): void
    {
        Product::factory()->create(['quantity' => 9, 'min_stock' => 10]);   // low
        Product::factory()->create(['quantity' => 10, 'min_stock' => 10]);  // at minimum: not low
        Product::factory()->create(['quantity' => 4, 'min_stock' => 3]);    // above its own minimum
        Product::factory()->create(['quantity' => 0, 'min_stock' => 10]);   // out, not low

        $this->assertSame(1, Product::lowStock()->count());
        $this->assertSame(1, Product::outOfStock()->count());
    }

    public function test_dashboard_and_product_list_agree_on_low_stock(): void
    {
        $admin = User::factory()->admin()->create();
        Product::factory()->create(['name' => 'Edge case', 'quantity' => 10, 'min_stock' => 10]);
        Product::factory()->create(['name' => 'Running low', 'quantity' => 3, 'min_stock' => 10]);

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertViewHas('kpis', fn ($k) => $k['low_stock'] === 1);
        $this->actingAs($admin)->get('/products?stock=low')->assertOk()->assertSee('Running low')->assertDontSee('Edge case');
    }
}
