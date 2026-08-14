<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductFeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $product = $request->integer('product') ? Product::find($request->integer('product')) : null;
        $reviews = ProductReview::query()->with('product.category')->when($product, fn ($query) => $query->whereBelongsTo($product))->latest()->get();
        $questions = ProductQuestion::query()->with('product.category')->when($product, fn ($query) => $query->whereBelongsTo($product))->latest()->get();

        return view('admin.feedback.index', compact('reviews', 'questions', 'product'));
    }

    public function approveReview(ProductReview $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('status', 'Review approved and published.');
    }

    public function destroyReview(ProductReview $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Review deleted.');
    }

    public function answerQuestion(Request $request, ProductQuestion $question): RedirectResponse
    {
        $data = $request->validate(['answer' => ['required', 'string', 'min:3', 'max:2000']]);
        $question->update(['answer' => $data['answer'], 'is_approved' => true, 'answered_at' => now()]);

        return back()->with('status', 'Answer saved and published.');
    }

    public function destroyQuestion(ProductQuestion $question): RedirectResponse
    {
        $question->delete();

        return back()->with('status', 'Question deleted.');
    }
}
