<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->unsignedInteger('stock_quantity')->nullable()->after('compare_at_price');
            $table->string('color_name', 100)->nullable()->after('stock_quantity');
            $table->json('color_options')->nullable()->after('color_name');
            $table->string('delivery_information', 255)->nullable()->after('color_options');
            $table->string('shipping_information', 255)->nullable()->after('delivery_information');
            $table->text('specifications')->nullable()->after('shipping_information');
            $table->text('product_details')->nullable()->after('specifications');
            $table->text('returns_information')->nullable()->after('product_details');
            $table->string('seo_description', 160)->nullable()->after('returns_information');
            $table->json('gallery_images')->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn([
                'stock_quantity',
                'color_name',
                'color_options',
                'delivery_information',
                'shipping_information',
                'specifications',
                'product_details',
                'returns_information',
                'seo_description',
                'gallery_images',
            ]);
        });
    }
};
