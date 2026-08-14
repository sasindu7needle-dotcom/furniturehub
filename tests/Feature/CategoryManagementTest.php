<?php

namespace Tests\Feature;

use App\Models\Category;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The PDO SQLite driver is not installed.');
        }

        $this->artisan('migrate:fresh');
    }

    private function asAdmin(): static
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_username' => 'admin']);
    }

    public function test_category_management_requires_admin_authentication(): void
    {
        $this->get('/admin/categories')->assertRedirect('/admin/login');
    }

    public function test_admin_can_create_a_category_that_appears_on_the_shop(): void
    {
        $this->asAdmin()->post('/admin/categories', [
            'name' => 'Bedroom',
            'description' => 'Furniture for restful bedrooms.',
            'sort_order' => 4,
            'is_active' => 1,
        ])->assertRedirect('/admin/categories');

        $category = Category::where('name', 'Bedroom')->firstOrFail();
        $this->assertSame('bedroom', $category->slug);
        $this->get('/shop')->assertOk()->assertSee('Bedroom');
    }

    public function test_admin_can_update_a_category_and_hide_it_from_the_shop(): void
    {
        $category = Category::where('slug', 'living-room')->firstOrFail();

        $this->asAdmin()->put("/admin/categories/{$category->id}", [
            'name' => 'Lounge',
            'description' => 'Updated description.',
            'sort_order' => 1,
        ])->assertRedirect('/admin/categories');

        $category->refresh();
        $this->assertSame('lounge', $category->slug);
        $this->assertFalse($category->is_active);
        $this->get('/shop')->assertDontSee('Lounge');
    }

    public function test_admin_can_delete_an_empty_category(): void
    {
        $category = Category::create([
            'name' => 'Empty Category',
            'slug' => 'empty-category',
            'description' => null,
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $this->asAdmin()->delete("/admin/categories/{$category->id}")
            ->assertRedirect('/admin/categories');

        $this->assertModelMissing($category);
        $this->get('/shop')->assertDontSee('Empty Category');
    }
}
