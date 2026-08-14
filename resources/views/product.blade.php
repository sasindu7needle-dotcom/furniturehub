<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $product->seo_description ?: Str::limit($product->description ?: 'Explore '.$product->name.' from Furniture Hub.', 155) }}">
    <title>{{ $product->name }} | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $colors = $product->color_options ?? ['#cf834e', '#74745d', '#5b685c', '#a64f48', '#aaa38b'];
    @endphp

    <section class="product-detail-shell relative bg-[#f1f5f3]">
        <div class="absolute inset-x-0 top-0 z-50">
            @include('partials.site-header', ['activePage' => 'shop'])
        </div>

        <div class="grid lg:grid-cols-[47%_53%]">
            <div class="relative h-[650px] overflow-hidden bg-brand-dark lg:h-[980px]">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center">
            </div>

            <div class="px-6 pb-20 pt-28 sm:px-10 lg:px-16 lg:pb-28 lg:pt-44 xl:px-24">
                <div class="mx-auto max-w-[700px]">
                    <div class="mb-2 flex flex-wrap items-baseline gap-4">
                        @if ($product->compare_at_price)<span class="text-sm text-gray-400 line-through">LKR {{ number_format((float) $product->compare_at_price, 2) }}</span>@endif
                        <span class="text-2xl font-semibold">LKR {{ number_format((float) $product->price, 2) }}</span>
                    </div>
                    <h1 class="mb-3 text-xl font-semibold tracking-[-0.02em] sm:text-2xl">{{ $product->name }}</h1>
                    <div class="mb-7 flex flex-wrap items-center gap-3 text-[11px]">
                        <span class="tracking-[0.12em]" aria-label="Average rating {{ $averageRating }} out of five">@for ($star = 1; $star <= 5; $star++)<span class="{{ $star <= round($averageRating) ? 'text-amber-400' : 'text-gray-300' }}">★</span>@endfor</span>
                        <a href="#reviews" class="border-b border-gray-400 text-gray-500">Read {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</a>
                    </div>

                    <p class="mb-7 text-xs leading-6 text-gray-500">{{ $product->description ?: 'A considered Furniture Hub piece created for comfortable, enduring spaces.' }}</p>

                    <div class="space-y-3 border-b border-gray-300 pb-7 text-xs text-gray-500">
                        <p class="flex items-center gap-3"><span class="text-brand-orange" aria-hidden="true">&bull;</span><strong class="font-medium text-gray-700">Category:</strong> {{ $product->category->name }}</p>
                        <p class="flex items-center gap-3"><span class="text-brand-orange" aria-hidden="true">&bull;</span><strong class="font-medium text-gray-700">SKU:</strong> {{ $product->sku ?: 'Not specified' }}</p>
                        <p class="flex items-center gap-3"><span class="text-brand-orange" aria-hidden="true">&bull;</span><strong class="font-medium text-gray-700">Availability:</strong> @if (is_null($product->stock_quantity)) Made to order @elseif ($product->stock_quantity > 0) {{ $product->stock_quantity }} in stock @else Currently unavailable @endif</p>
                    </div>

                    @if ($colors !== [])
                    <div class="py-8">
                        <p class="mb-4 text-xs font-medium">Color: <span class="text-gray-500">{{ $product->color_name ?: 'Natural finish' }}</span></p>
                        <div class="flex items-center gap-3" aria-label="Available finishes">
                            @foreach ($colors as $index => $color)
                                <button type="button" class="h-7 w-7 rounded-full border-2 {{ $index === 0 ? 'border-white ring-1 ring-gray-400' : 'border-transparent' }}" style="background-color: {{ $color }}" aria-label="Choose color {{ $index + 1 }}"></button>
                            @endforeach
                            <span class="text-[10px] text-gray-400">+ more</span>
                        </div>
                    </div>
                    @endif

                    <div class="mb-6">
                        <p class="mb-3 text-xs font-medium">Quantity</p>
                        <div class="grid gap-3 sm:grid-cols-[150px_1fr_1fr]">
                            <div class="flex h-12 items-center justify-between bg-white px-4 text-sm">
                                <button type="button" aria-label="Decrease quantity" class="text-gray-500">−</button>
                                <span>1</span>
                                <button type="button" aria-label="Increase quantity" class="text-gray-500">+</button>
                            </div>
                            <button type="button" @disabled($product->stock_quantity === 0) class="h-12 bg-brand-orange text-[11px] font-semibold uppercase tracking-wide text-white transition hover:bg-brand-orange-hover disabled:cursor-not-allowed disabled:bg-gray-400">Buy Now <span aria-hidden="true">🛒</span></button>
                            <button type="button" @disabled($product->stock_quantity === 0) class="h-12 border border-gray-400 text-[11px] font-semibold uppercase tracking-wide transition hover:border-brand-dark hover:bg-brand-dark hover:text-white disabled:cursor-not-allowed disabled:opacity-50">Add to Cart ♡</button>
                        </div>
                    </div>

                    <div class="mb-8 space-y-3 text-xs text-gray-500">
                        <p>◉&nbsp; Delivery: <strong class="font-medium text-gray-700">{{ $product->delivery_information ?: 'Delivery timing is confirmed after your order.' }}</strong></p>
                        <p>♧&nbsp; Shipping: <strong class="font-medium text-gray-700">{{ $product->shipping_information ?: 'Contact our team for shipping options and rates.' }}</strong></p>
                    </div>

                    <div class="border-t border-gray-300">
                        <details class="group border-b border-gray-300 py-5" open>
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium [&::-webkit-details-marker]:hidden">Specs &amp; Info <span class="text-gray-400 group-open:rotate-180">⌄</span></summary>
                            <p class="pt-4 text-xs leading-6 text-gray-500">{!! nl2br(e($product->specifications ?: $product->description ?: 'Contact our team for full specifications, materials, and finishing details.')) !!}</p>
                        </details>
                        <details class="group border-b border-gray-300 py-5">
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium [&::-webkit-details-marker]:hidden">Product Details <span class="text-gray-400 group-open:rotate-180">⌄</span></summary>
                            <p class="pt-4 text-xs leading-6 text-gray-500">{!! nl2br(e($product->product_details ?: $product->description ?: 'Contact our team for construction and finishing details.')) !!}</p>
                        </details>
                        <details class="group border-b border-gray-300 py-5">
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium [&::-webkit-details-marker]:hidden">Return &amp; Exchanges <span class="text-gray-400 group-open:rotate-180">⌄</span></summary>
                            <p class="pt-4 text-xs leading-6 text-gray-500">{!! nl2br(e($product->returns_information ?: 'Returns and exchanges are accepted in accordance with our store policy.')) !!}</p>
                        </details>
                    </div>

                    <div class="my-8 flex flex-col items-center justify-center gap-3 bg-brand-dark px-6 py-7 text-white">
                        @include('partials.payment-logos')
                        <p class="text-[10px] text-gray-400">Guarantee safe &amp; secure checkout</p>
                    </div>

                    <div class="flex flex-col gap-5 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">
                        <p><strong class="font-medium text-gray-700">Category:</strong>&nbsp; {{ $product->category->name }}</p>
                        <div class="flex gap-2">
                            @foreach (['t', 'f', '▶', '◎'] as $social)
                                <a href="#" class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-dark text-[10px] text-white hover:bg-brand-orange" aria-label="Share product">{{ $social }}</a>
                            @endforeach
                        </div>
                    </div>

                    <section id="reviews" class="mt-16">
                        <h2 class="border-b border-gray-300 pb-5 text-xl font-semibold">Customer Reviews</h2>
                        <div class="grid gap-8 border-b border-gray-300 py-8 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div class="flex items-center gap-7">
                                <span class="text-4xl font-semibold">{{ $reviewCount ? number_format($averageRating, 1) : '—' }}</span>
                                <div>
                                    <p class="mb-2 tracking-[0.12em]" aria-label="Average rating {{ $averageRating }} out of 5">@for ($star = 1; $star <= 5; $star++)<span class="{{ $star <= round($averageRating) ? 'text-amber-400' : 'text-gray-300' }}">★</span>@endfor</p>
                                    <p class="text-[10px] text-gray-400">{{ $reviewCount }} {{ Str::plural('Review', $reviewCount) }}, {{ $product->answeredQuestions->count() }} answered {{ Str::plural('question', $product->answeredQuestions->count()) }}</p>
                                </div>
                            </div>
                            <div class="grid gap-3">
                                <a href="#write-review" data-open-details="write-review" class="bg-brand-orange px-7 py-3 text-center text-[10px] font-semibold text-white">✎ &nbsp;WRITE A REVIEW</a>
                                <a href="#ask-question" data-open-details="ask-question" class="border border-gray-400 px-7 py-3 text-center text-[10px] font-semibold">ASK A QUESTION</a>
                            </div>
                        </div>

                        @if (session('feedback_status'))<div class="mt-6 border-l-2 border-emerald-500 bg-emerald-50 px-5 py-4 text-xs text-emerald-700" role="status">{{ session('feedback_status') }}</div>@endif
                        @if ($errors->any())<div class="mt-6 border-l-2 border-red-500 bg-red-50 px-5 py-4 text-xs text-red-700" role="alert">Please review the highlighted feedback fields.</div>@endif

                        <div class="grid gap-5 border-b border-gray-300 py-7 lg:grid-cols-2">
                            <details id="write-review" class="group scroll-mt-28 rounded border border-gray-300 bg-white p-5" @if (old('feedback_type') === 'review' && $errors->any()) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold [&::-webkit-details-marker]:hidden">Write a review <span class="text-brand-orange group-open:rotate-45">+</span></summary>
                                <form action="{{ route('product.reviews.store', $product) }}" method="post" class="mt-6 grid gap-4 sm:grid-cols-2">@csrf<input type="hidden" name="feedback_type" value="review">
                                    <div><label for="review-name" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Name *</label><input id="review-name" name="name" value="{{ old('feedback_type') === 'review' ? old('name') : '' }}" required maxlength="100" autocomplete="name" class="h-11 w-full border border-gray-300 px-3 text-xs outline-none focus:border-brand-orange"></div>
                                    <div><label for="review-email" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Email *</label><input id="review-email" name="email" type="email" value="{{ old('feedback_type') === 'review' ? old('email') : '' }}" required maxlength="150" autocomplete="email" class="h-11 w-full border border-gray-300 px-3 text-xs outline-none focus:border-brand-orange"></div>
                                    <div><label for="rating" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Rating *</label><select id="rating" name="rating" required class="h-11 w-full border border-gray-300 bg-white px-3 text-xs outline-none focus:border-brand-orange"><option value="">Choose rating</option>@for ($rating = 5; $rating >= 1; $rating--)<option value="{{ $rating }}" @selected(old('feedback_type') === 'review' && (int) old('rating') === $rating)>{{ $rating }} / 5</option>@endfor</select></div>
                                    <div><label for="review-title" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Title</label><input id="review-title" name="title" value="{{ old('feedback_type') === 'review' ? old('title') : '' }}" maxlength="150" class="h-11 w-full border border-gray-300 px-3 text-xs outline-none focus:border-brand-orange"></div>
                                    <div class="sm:col-span-2"><label for="review-body" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Review *</label><textarea id="review-body" name="body" required minlength="10" maxlength="2000" rows="5" class="w-full border border-gray-300 px-3 py-3 text-xs leading-6 outline-none focus:border-brand-orange">{{ old('feedback_type') === 'review' ? old('body') : '' }}</textarea></div>
                                    <div class="sm:col-span-2"><p class="mb-4 text-[9px] leading-5 text-gray-400">Your email remains private. Reviews appear after admin approval.</p><button class="bg-brand-orange px-7 py-3 text-[10px] font-semibold uppercase tracking-wide text-white">Submit review</button></div>
                                </form>
                            </details>

                            <details id="ask-question" class="group scroll-mt-28 rounded border border-gray-300 bg-white p-5" @if (old('feedback_type') === 'question' && $errors->any()) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold [&::-webkit-details-marker]:hidden">Ask a question <span class="text-brand-orange group-open:rotate-45">+</span></summary>
                                <form action="{{ route('product.questions.store', $product) }}" method="post" class="mt-6 grid gap-4 sm:grid-cols-2">@csrf<input type="hidden" name="feedback_type" value="question">
                                    <div><label for="question-name" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Name *</label><input id="question-name" name="name" value="{{ old('feedback_type') === 'question' ? old('name') : '' }}" required maxlength="100" autocomplete="name" class="h-11 w-full border border-gray-300 px-3 text-xs outline-none focus:border-brand-orange"></div>
                                    <div><label for="question-email" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Email *</label><input id="question-email" name="email" type="email" value="{{ old('feedback_type') === 'question' ? old('email') : '' }}" required maxlength="150" autocomplete="email" class="h-11 w-full border border-gray-300 px-3 text-xs outline-none focus:border-brand-orange"></div>
                                    <div class="sm:col-span-2"><label for="question-body" class="mb-2 block text-[9px] font-semibold uppercase tracking-wide text-gray-500">Question *</label><textarea id="question-body" name="question" required minlength="10" maxlength="2000" rows="5" class="w-full border border-gray-300 px-3 py-3 text-xs leading-6 outline-none focus:border-brand-orange">{{ old('feedback_type') === 'question' ? old('question') : '' }}</textarea></div>
                                    <div class="sm:col-span-2"><p class="mb-4 text-[9px] leading-5 text-gray-400">Your email remains private. The answer appears after our team responds.</p><button class="border border-brand-dark px-7 py-3 text-[10px] font-semibold uppercase tracking-wide transition hover:bg-brand-dark hover:text-white">Send question</button></div>
                                </form>
                            </details>
                        </div>

                        <div class="border-b border-gray-300 py-5 text-[11px]"><span class="mr-3 rounded-full bg-gray-200 px-4 py-2">Reviews ({{ $reviewCount }})</span><span class="text-gray-500">Questions ({{ $product->answeredQuestions->count() }})</span></div>

                        @forelse ($product->approvedReviews as $review)
                            <article class="border-b border-gray-300 py-8"><div class="mb-4 flex items-start gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-dark text-sm font-semibold uppercase text-brand-orange">{{ mb_substr($review->name, 0, 1) }}</span><div><p class="mb-1">@for ($star = 1; $star <= 5; $star++)<span class="{{ $star <= $review->rating ? 'text-amber-400' : 'text-gray-300' }}">★</span>@endfor <span class="ml-2 text-[10px] text-gray-400">{{ $review->created_at->diffForHumans() }}</span></p><p class="text-xs font-semibold uppercase">{{ $review->name }}</p></div></div>@if ($review->title)<h3 class="mb-3 text-sm font-semibold">{{ $review->title }}</h3>@endif<p class="text-xs leading-6 text-gray-500">{{ $review->body }}</p></article>
                        @empty
                            <div class="border-b border-gray-300 py-10 text-center"><p class="text-sm font-medium">No published reviews yet.</p><p class="mt-2 text-xs text-gray-500">Be the first to share your experience.</p></div>
                        @endforelse

                        @if ($product->answeredQuestions->isNotEmpty())
                            <div class="pt-9"><h3 class="mb-4 text-lg font-semibold">Answered Questions</h3>@foreach ($product->answeredQuestions as $question)<article class="mb-4 rounded bg-white p-5 last:mb-0"><p class="text-xs leading-6 text-gray-700"><strong class="mr-2 text-brand-orange">Q.</strong>{{ $question->question }}</p><p class="mt-4 border-t border-gray-200 pt-4 text-xs leading-6 text-gray-500"><strong class="mr-2 text-brand-dark">A.</strong>{{ $question->answer }}</p><p class="mt-3 text-[9px] text-gray-400">Asked by {{ $question->name }}</p></article>@endforeach</div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </section>

    <section class="product-lifestyle site-panel site-panel--section grid min-h-[600px] grid-cols-2 gap-1 bg-white lg:min-h-[760px]" data-lifestyle-gallery aria-label="{{ $product->name }} lifestyle gallery">
        @foreach ($product->gallery_image_urls as $index => $galleryImage)
            @php
                $widePanel = $index >= 2;
                $featuredPanel = $index === 3 || ($loop->count < 4 && $loop->last);
            @endphp
            <figure class="product-lifestyle__panel {{ $widePanel ? 'col-span-2' : '' }} {{ $featuredPanel ? 'product-lifestyle__panel--featured is-active min-h-[480px]' : 'min-h-[360px]' }}" tabindex="0">
                <img src="{{ $galleryImage }}" alt="{{ $product->name }} lifestyle view {{ $index + 1 }}" class="product-lifestyle__image">
                <figcaption class="sr-only">{{ $product->name }} lifestyle view {{ $index + 1 }}</figcaption>
            </figure>
        @endforeach
    </section>

    @if ($relatedProducts->isNotEmpty())
    <section class="bg-white py-20 sm:py-28 lg:py-36">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-wide text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Our Products</p>
            <h2 class="mb-14 text-3xl font-medium tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Discover similar <span class="text-gray-400">products</span></h2>
            <div class="grid gap-x-7 gap-y-14 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <article class="group">
                        <a href="{{ route('product.show', $relatedProduct) }}" class="relative mb-5 block aspect-[2/3] overflow-hidden bg-gray-100">
                            <img src="{{ $relatedProduct->image_url }}" alt="{{ $relatedProduct->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]">
                            <span class="absolute left-4 top-4 bg-white px-3 py-2 text-[9px] font-semibold shadow-sm">{{ $relatedProduct->category->name }}</span>
                        </a>
                        <h3 class="mb-3 text-sm font-semibold">{{ $relatedProduct->name }}</h3>
                        @php($relatedColors = $relatedProduct->color_options ?? $colors)
                        @if ($relatedColors !== [])
                        <div class="mb-3 flex items-center gap-2">
                            @foreach ($relatedColors as $color)
                                <span class="h-4 w-4 rounded-full border border-black/5" style="background-color: {{ $color }}"></span>
                            @endforeach
                            <span class="text-[10px] text-gray-400">+ more</span>
                        </div>
                        @endif
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="text-lg font-semibold">LKR {{ number_format((float) $relatedProduct->price, 2) }}</span>
                            @if ($relatedProduct->compare_at_price)<span class="text-[10px] text-gray-400 line-through">LKR {{ number_format((float) $relatedProduct->compare_at_price, 2) }}</span>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section id="contact" class="site-panel site-panel--contact grid min-h-[535px] grid-cols-1 overflow-hidden bg-brand-dark lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[535px]">
            <img src="{{ asset('images/product/contact.webp') }}" alt="Relaxed tropical living space" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-brand-dark/90"></div>
        </div>
        <div class="flex items-center px-8 py-16 sm:px-14 lg:px-20 xl:px-28">
            <div class="max-w-lg">
                <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase text-gray-300 before:block before:h-px before:w-10 before:bg-gray-400">Contact Us</p>
                <h2 class="mb-9 text-4xl font-medium leading-tight tracking-[-0.03em] text-white sm:text-5xl lg:text-[55px]">Your dream space<br><span class="text-gray-500">starts here...!</span></h2>
                <a href="{{ route('contact') }}" class="inline-block bg-brand-orange px-9 py-4 text-[11px] font-semibold text-white transition hover:bg-brand-orange-hover">CONTACT US NOW</a>
            </div>
        </div>
    </section>

    @include('partials.site-footer', ['newsletterId' => 'product-newsletter-email'])
</body>
</html>
