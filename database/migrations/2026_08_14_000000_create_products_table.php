<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable()->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('compare_at_price', 12, 2)->nullable();
            $table->string('image_path');
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'is_active', 'sort_order']);
        });

        $categories = DB::table('categories')->pluck('id', 'slug');
        $seedProducts = [
            ['category' => 'living-room', 'image' => 'product-1.webp', 'compare' => 9500],
            ['category' => 'outdoor', 'image' => 'product-2.webp', 'compare' => 10000],
            ['category' => 'dining-room', 'image' => 'product-3.webp', 'compare' => 10000],
            ['category' => 'living-room', 'image' => 'product-4.webp', 'compare' => 10000],
            ['category' => 'dining-room', 'image' => 'product-5.webp', 'compare' => 10000],
            ['category' => 'outdoor', 'image' => 'product-6.webp', 'compare' => 10000],
            ['category' => 'living-room', 'image' => 'product-7.webp', 'compare' => 10000],
            ['category' => 'dining-room', 'image' => 'product-8.webp', 'compare' => 10000],
        ];

        foreach ($seedProducts as $index => $product) {
            if (! isset($categories[$product['category']])) {
                continue;
            }

            DB::table('products')->insert([
                'category_id' => $categories[$product['category']],
                'name' => 'Handicraft Wooden Chair',
                'slug' => 'handicraft-wooden-chair-'.($index + 1),
                'sku' => 'FHC-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'description' => 'A handcrafted wooden chair designed for comfortable, considered living.',
                'price' => 9000,
                'compare_at_price' => $product['compare'],
                'image_path' => 'images/shop/'.$product['image'],
                'is_active' => true,
                'is_featured' => $index < 4,
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
