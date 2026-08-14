<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductFeedbackController extends Controller
{
    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $this->ensureProductIsVisible($product);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:150'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        $product->reviews()->create($data);

        return redirect()->to(route('product.show', $product).'#reviews')->with('feedback_status', 'Thank you. Your review was submitted for approval.');
    }

    public function storeQuestion(Request $request, Product $product): RedirectResponse
    {
        $this->ensureProductIsVisible($product);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'question' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        $product->questions()->create($data);

        return redirect()->to(route('product.show', $product).'#reviews')->with('feedback_status', 'Thank you. Your question was sent to our team.');
    }

    private function ensureProductIsVisible(Product $product): void
    {
        $product->loadMissing('category');
        abort_unless($product->is_active && $product->category?->is_active, 404);
    }
}
