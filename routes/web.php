<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductFeedbackController as AdminProductFeedbackController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductFeedbackController;
use App\Http\Controllers\ShopController;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about-us', function () {
    return view('aboutus');
})->name('about');

Route::get('/aboutus', function () {
    return view('aboutus');
});

Route::get('/shop', [ShopController::class, 'index'])->name('shop');

Route::get('/shop/handicraft-wooden-chair', function () {
    $product = Product::query()->where('is_active', true)->orderBy('sort_order')->firstOrFail();

    return redirect()->route('product.show', $product);
})->name('product.legacy');
Route::get('/shop/{product}', [ProductController::class, 'show'])->name('product.show');
Route::post('/shop/{product}/reviews', [ProductFeedbackController::class, 'storeReview'])->middleware('throttle:5,1')->name('product.reviews.store');
Route::post('/shop/{product}/questions', [ProductFeedbackController::class, 'storeQuestion'])->middleware('throttle:5,1')->name('product.questions.store');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/projects', function () {
    return view('projects');
})->name('projects');

Route::get('/news', function () {
    return view('news');
})->name('news');

Route::get('/contact-us', [ContactController::class, 'create'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::middleware('admin.auth')->group(function (): void {
        Route::get('/', fn () => view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'productCount' => Product::count(),
            'featuredCount' => Product::where('is_featured', true)->count(),
            'pendingFeedbackCount' => ProductReview::where('is_approved', false)->count() + ProductQuestion::whereNull('answer')->count(),
        ]))->name('dashboard');
        Route::resource('categories', CategoryController::class)->except(['create', 'show']);
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::get('/feedback', [AdminProductFeedbackController::class, 'index'])->name('feedback.index');
        Route::patch('/feedback/reviews/{review}/approve', [AdminProductFeedbackController::class, 'approveReview'])->name('feedback.reviews.approve');
        Route::delete('/feedback/reviews/{review}', [AdminProductFeedbackController::class, 'destroyReview'])->name('feedback.reviews.destroy');
        Route::patch('/feedback/questions/{question}/answer', [AdminProductFeedbackController::class, 'answerQuestion'])->name('feedback.questions.answer');
        Route::delete('/feedback/questions/{question}', [AdminProductFeedbackController::class, 'destroyQuestion'])->name('feedback.questions.destroy');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
