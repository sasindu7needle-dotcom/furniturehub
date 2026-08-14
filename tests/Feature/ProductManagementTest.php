<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The PDO SQLite driver is not installed.');
        }

        $this->artisan('migrate:fresh');
        Storage::fake('uploads');
    }

    private function asAdmin(): static
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_username' => 'admin']);
    }

    private function image(string $name = 'chair.jpg'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 800, 1000);
    }

    public function test_product_management_requires_admin_authentication(): void
    {
        $this->get('/admin/products')->assertRedirect('/admin/login');
    }

    public function test_products_are_grouped_by_admin_categories(): void
    {
        $this->asAdmin()->get('/admin/products')
            ->assertOk()
            ->assertSee('Living Room')
            ->assertSee('Dining Room')
            ->assertSee('Outdoor')
            ->assertSee('Handicraft Wooden Chair');
    }

    public function test_product_form_has_dynamic_colour_controls(): void
    {
        $product = Product::firstOrFail();

        $this->asAdmin()->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('data-color-swatches', false)
            ->assertSee('data-add-color', false)
            ->assertSee('data-remove-color', false);
    }

    public function test_admin_can_create_a_product_that_appears_in_the_shop(): void
    {
        $category = Category::where('slug', 'living-room')->firstOrFail();

        $this->asAdmin()->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Cane Lounge Chair',
            'sku' => 'CLC-001',
            'description' => 'A relaxed cane chair.',
            'price' => 14500,
            'compare_at_price' => 16000,
            'stock_quantity' => 7,
            'color_name' => 'Warm Walnut',
            'colors' => ['#8b5e3c', '#d3b58d'],
            'delivery_information' => 'Delivery within 7 working days.',
            'shipping_information' => 'Islandwide delivery is available.',
            'specifications' => 'Solid timber frame.\nHeight: 82 cm.',
            'product_details' => 'Hand finished by local craftspeople.',
            'returns_information' => 'Contact us within 7 days of delivery.',
            'seo_description' => 'A warm walnut cane lounge chair from Furniture Hub.',
            'sort_order' => 20,
            'image' => $this->image(),
            'gallery_images' => [$this->image('detail-one.jpg'), $this->image('detail-two.webp')],
            'is_active' => 1,
            'is_featured' => 1,
        ])->assertRedirect(route('admin.products.index', ['category' => $category->id]));

        $product = Product::where('sku', 'CLC-001')->firstOrFail();
        $this->assertSame(['#8b5e3c', '#d3b58d'], $product->color_options);
        Storage::disk('uploads')->assertExists($product->image_path);
        $this->assertStringStartsWith('products/living-room/main/', $product->image_path);
        $this->assertCount(2, $product->gallery_images);
        foreach ($product->gallery_images as $galleryImage) {
            $this->assertStringStartsWith('products/living-room/gallery/', $galleryImage);
            Storage::disk('uploads')->assertExists($galleryImage);
        }
        $this->get('/shop')->assertOk()->assertSee('Cane Lounge Chair')->assertSee(route('product.show', $product));
        $this->get(route('product.show', $product))->assertOk()
            ->assertSee('Cane Lounge Chair')
            ->assertSee('CLC-001')
            ->assertSee('Warm Walnut')
            ->assertSee('7 in stock')
            ->assertSee('Delivery within 7 working days.')
            ->assertSee('Solid timber frame.')
            ->assertSee('Hand finished by local craftspeople.')
            ->assertSee('Contact us within 7 days of delivery.');
    }

    public function test_admin_can_edit_and_hide_a_product(): void
    {
        $product = Product::firstOrFail();
        $category = Category::where('slug', 'outdoor')->firstOrFail();

        $this->asAdmin()->put('/admin/products/'.$product->id, [
            'category_id' => $category->id,
            'name' => 'Updated Outdoor Chair',
            'sku' => $product->sku,
            'description' => 'Updated details.',
            'price' => 12000,
            'compare_at_price' => 13000,
            'sort_order' => 2,
        ])->assertRedirect(route('admin.products.index', ['category' => $category->id]));

        $product->refresh();
        $this->assertSame($category->id, $product->category_id);
        $this->assertFalse($product->is_active);
        $this->get('/shop')->assertDontSee('Updated Outdoor Chair');
        $this->get(route('product.show', $product))->assertNotFound();
    }

    public function test_admin_can_remove_all_product_colour_swatches(): void
    {
        $product = Product::firstOrFail();
        $product->update(['color_options' => ['#123456', '#abcdef']]);

        $this->asAdmin()->put('/admin/products/'.$product->id, [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'sku' => $product->sku,
            'description' => $product->description,
            'price' => $product->price,
            'sort_order' => $product->sort_order,
            'colors_submitted' => 1,
            'is_active' => 1,
        ])->assertRedirect();

        $product->refresh();
        $this->assertSame([], $product->color_options);
        $this->get(route('product.show', $product))->assertOk()->assertDontSee('Color:');
    }

    public function test_uploaded_image_moves_when_product_category_changes(): void
    {
        $livingRoom = Category::where('slug', 'living-room')->firstOrFail();
        $outdoor = Category::where('slug', 'outdoor')->firstOrFail();
        $product = Product::create([
            'category_id' => $livingRoom->id,
            'name' => 'Moveable Chair',
            'slug' => 'moveable-chair',
            'price' => 5000,
            'image_path' => 'products/living-room/main/moveable.jpg',
            'gallery_images' => ['products/living-room/gallery/moveable-detail.jpg'],
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 30,
        ]);
        Storage::disk('uploads')->put($product->image_path, 'image');
        Storage::disk('uploads')->put($product->gallery_images[0], 'gallery image');

        $this->asAdmin()->put('/admin/products/'.$product->id, [
            'category_id' => $outdoor->id,
            'name' => $product->name,
            'price' => $product->price,
            'sort_order' => $product->sort_order,
            'is_active' => 1,
        ])->assertRedirect();

        $product->refresh();
        $this->assertSame('products/outdoor/main/moveable.jpg', $product->image_path);
        $this->assertSame(['products/outdoor/gallery/moveable-detail.jpg'], $product->gallery_images);
        Storage::disk('uploads')->assertMissing('products/living-room/main/moveable.jpg');
        Storage::disk('uploads')->assertMissing('products/living-room/gallery/moveable-detail.jpg');
        Storage::disk('uploads')->assertExists('products/outdoor/main/moveable.jpg');
        Storage::disk('uploads')->assertExists('products/outdoor/gallery/moveable-detail.jpg');
    }

    public function test_uploaded_images_move_when_category_is_renamed(): void
    {
        $category = Category::create(['name' => 'Study', 'slug' => 'study', 'sort_order' => 9, 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Study Chair',
            'slug' => 'study-chair',
            'price' => 5000,
            'image_path' => 'products/study/main/study-chair.jpg',
            'gallery_images' => ['products/study/gallery/study-chair-detail.jpg'],
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 1,
        ]);
        Storage::disk('uploads')->put($product->image_path, 'image');
        Storage::disk('uploads')->put($product->gallery_images[0], 'gallery image');

        $this->asAdmin()->put('/admin/categories/'.$category->id, [
            'name' => 'Home Office',
            'sort_order' => 9,
            'is_active' => 1,
        ])->assertRedirect('/admin/categories');

        $product->refresh();
        $this->assertSame('products/home-office/main/study-chair.jpg', $product->image_path);
        $this->assertSame(['products/home-office/gallery/study-chair-detail.jpg'], $product->gallery_images);
        Storage::disk('uploads')->assertMissing('products/study/main/study-chair.jpg');
        Storage::disk('uploads')->assertMissing('products/study/gallery/study-chair-detail.jpg');
        Storage::disk('uploads')->assertExists('products/home-office/main/study-chair.jpg');
        Storage::disk('uploads')->assertExists('products/home-office/gallery/study-chair-detail.jpg');
    }

    public function test_admin_can_delete_a_product(): void
    {
        $category = Category::where('slug', 'living-room')->firstOrFail();
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Temporary Chair',
            'slug' => 'temporary-chair',
            'price' => 1000,
            'image_path' => 'products/temporary.jpg',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 99,
        ]);
        Storage::disk('uploads')->put($product->image_path, 'image');

        $this->asAdmin()->delete('/admin/products/'.$product->id)->assertRedirect();

        $this->assertModelMissing($product);
        Storage::disk('uploads')->assertMissing('products/temporary.jpg');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::where('slug', 'living-room')->firstOrFail();

        $this->asAdmin()->delete('/admin/categories/'.$category->id)
            ->assertRedirect('/admin/categories')
            ->assertSessionHasErrors('category');

        $this->assertModelExists($category);
    }
}
