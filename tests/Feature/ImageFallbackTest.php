<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageFallbackTest extends TestCase
{
    public function test_a_missing_upload_falls_back_to_the_placeholder(): void
    {
        Storage::fake('public');

        $product = new Product(['image' => 'storage/product_images/gone.jpg']);

        $this->assertNull($product->image_url);
    }

    public function test_an_existing_upload_is_shown(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->create('box.jpg', 10, 'image/jpeg')->store('product_images', 'public');

        $product = new Product(['image' => 'storage/' . $path]);

        $this->assertStringEndsWith('/storage/' . $path, $product->image_url);
    }
}
