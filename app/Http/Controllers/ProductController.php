<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        $product->load([
            'category',
            'approvedReviews' => fn ($query) => $query->latest(),
            'answeredQuestions' => fn ($query) => $query->latest(),
        ]);
        abort_unless($product->is_active && $product->category?->is_active, 404);

        $relatedProducts = Product::query()
            ->with('category')
            ->whereKeyNot($product->getKey())
            ->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->orderByRaw('category_id = ? desc', [$product->category_id])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $reviewCount = $product->approvedReviews->count();
        $averageRating = $reviewCount ? round((float) $product->approvedReviews->avg('rating'), 1) : 0;

        return view('product', compact('product', 'relatedProducts', 'reviewCount', 'averageRating'));
    }
}
