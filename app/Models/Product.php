<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'compare_at_price',
        'stock_quantity',
        'color_name',
        'color_options',
        'delivery_information',
        'shipping_information',
        'specifications',
        'product_details',
        'returns_information',
        'seo_description',
        'image_path',
        'gallery_images',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'color_options' => 'array',
            'gallery_images' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class);
    }

    public function answeredQuestions(): HasMany
    {
        return $this->questions()->where('is_approved', true)->whereNotNull('answer');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): string
    {
        return Str::startsWith($this->image_path, 'images/')
            ? asset($this->image_path)
            : asset('uploads/'.$this->image_path);
    }

    public function getGalleryImageUrlsAttribute(): array
    {
        if ($this->gallery_images) {
            return array_map(fn (string $path): string => Str::startsWith($path, 'images/') ? asset($path) : asset('uploads/'.$path), $this->gallery_images);
        }

        return [
            asset('images/product/lifestyle-pool.webp'),
            asset('images/product/lifestyle-green.webp'),
            asset('images/product/lifestyle-yellow.webp'),
            asset('images/product/lifestyle-main-clean.webp'),
            asset('images/product/lifestyle-peach.webp'),
        ];
    }
}
