<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample catalog and orders for local demos. Runs only in the local environment.
 * Every stock change goes through StockService, so the movement history is real.
 */
class DemoDataSeeder extends Seeder
{
    public function run(StockService $stock): void
    {
        if (Product::exists()) {
            $this->command?->info('Products already exist, demo data skipped.');

            return;
        }

        $admin = User::where('role', 'admin')->firstOrFail();

        $email = env('DEMO_EMPLOYEE_EMAIL', 'employee@annistock.test');
        $password = env('DEMO_EMPLOYEE_PASSWORD') ?: Str::password(16);
        $employee = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Salma Idrissi', 'password' => $password, 'role' => 'employee']
        );
        if ($employee->wasRecentlyCreated && ! env('DEMO_EMPLOYEE_PASSWORD')) {
            $this->command?->warn("Demo employee {$email}, generated password (shown once): {$password}");
        }

        $catalog = [
            'Office supplies' => [['A4 paper ream', 4.90, 140, 40], ['Ballpoint pens (box of 50)', 7.50, 8, 15], ['Stapler', 6.20, 32, 10], ['Sticky notes pack', 3.10, 0, 20]],
            'Electronics' => [['Wireless mouse', 18.00, 45, 10], ['USB-C hub', 34.90, 6, 8], ['27" monitor', 219.00, 12, 4], ['Laptop stand', 29.50, 23, 10]],
            'Cleaning' => [['Surface cleaner 5L', 12.40, 3, 10], ['Microfibre cloths (10)', 8.90, 60, 15], ['Hand soap 1L', 4.30, 75, 20]],
            'Packaging' => [['Cardboard box M', 1.20, 380, 100], ['Packing tape', 2.60, 9, 30], ['Bubble wrap roll', 15.00, 18, 5]],
        ];

        // Opening stock is dated before the first demo order.
        Carbon::setTestNow(now()->subMonths(6));
        foreach ($catalog as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName], ['slug' => Str::slug($categoryName)]);
            foreach ($items as [$name, $price, $qty, $min]) {
                $product = Product::create([
                    'name' => $name, 'price' => $price, 'quantity' => $qty + 40, 'min_stock' => $min,
                    'category_id' => $category->id, 'description' => "{$name} for everyday business use.",
                ]);
                $stock->recordOpening($product, $admin);
            }
        }

        Carbon::setTestNow();

        // Orders spread over the last months, then bring stock to the target levels.
        $products = Product::all();
        $plan = [[5, 'completed'], [4, 'completed'], [3, 'completed'], [3, 'cancelled'], [2, 'completed'], [1, 'completed'], [1, 'processing'], [0, 'completed'], [0, 'pending'], [0, 'pending']];

        foreach ($plan as $i => [$monthsAgo, $status]) {
            Carbon::setTestNow(now()->subMonths($monthsAgo)->subDays($i));
            $lines = $products->random(3)->mapWithKeys(fn ($p) => [$p->id => rand(1, 3)])->all();
            $order = $stock->placeOrder($i % 2 ? $employee : $admin, $lines, 'PO-' . (1040 + $i));
            if ($status !== 'pending') {
                $path = ['processing' => ['processing'], 'completed' => ['processing', 'completed'], 'cancelled' => ['cancelled']][$status];
                foreach ($path as $next) {
                    $order = $stock->changeStatus($order, $next, $admin);
                }
            }
            Carbon::setTestNow();
        }

        foreach ($catalog as $items) {
            foreach ($items as [$name, , $qty]) {
                $stock->adjustTo(Product::where('name', $name)->first(), $qty, $admin, 'Stocktake');
            }
        }

        $stock->restock(Product::where('name', 'Wireless mouse')->first(), 20, $admin, 'Supplier delivery');
    }
}
