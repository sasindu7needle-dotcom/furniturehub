<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Shop the handcrafted wooden chair from Furniture Hub, available in a selection of natural finishes.">
    <title>Handicraft Wooden Chair | Furniture Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $relatedProducts = [
            ['image' => 'related-1.webp', 'oldPrice' => 'LKR 9,500.00'],
            ['image' => 'related-2.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'related-3.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'related-4.webp', 'oldPrice' => 'LKR 10,000.00'],
        ];

        $colors = ['#cf834e', '#74745d', '#5b685c', '#a64f48', '#aaa38b'];
    @endphp

    <section class="product-detail-shell relative bg-[#f1f5f3]">
        <div class="absolute inset-x-0 top-0 z-50">
            @include('partials.site-header', ['activePage' => 'shop', 'contactHref' => '#contact'])
        </div>

        <div class="grid lg:grid-cols-[47%_53%]">
            <div class="relative h-[650px] overflow-hidden bg-brand-dark lg:h-[980px]">
                <img src="{{ asset('images/product/main.webp') }}" alt="Handcrafted cane-backed wooden chair in a lush garden setting" class="h-full w-full object-cover object-center">
            </div>

            <div class="px-6 pb-20 pt-28 sm:px-10 lg:px-16 lg:pb-28 lg:pt-44 xl:px-24">
                <div class="mx-auto max-w-[700px]">
                    <div class="mb-2 flex flex-wrap items-baseline gap-4">
                        <span class="text-sm text-gray-400 line-through">LKR 9,500.00</span>
                        <span class="text-2xl font-semibold">LKR 10,000.00</span>
                    </div>
                    <h1 class="mb-3 text-xl font-semibold tracking-[-0.02em] sm:text-2xl">Handicraft Wooden Chair</h1>
                    <div class="mb-7 flex flex-wrap items-center gap-3 text-[11px]">
                        <span class="tracking-[0.12em] text-amber-400" aria-label="Four out of five stars">★★★★<span class="text-gray-300">★</span></span>
                        <a href="#reviews" class="border-b border-gray-400 text-gray-500">Read 257 reviews</a>
                    </div>

                    <p class="mb-7 text-xs leading-6 text-gray-500">Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>

                    <div class="space-y-3 border-b border-gray-300 pb-7 text-xs text-gray-500">
                        <p class="flex items-center gap-3"><span aria-hidden="true">◉</span><strong class="font-medium text-gray-700">17 people</strong> are viewing this right now</p>
                        <p class="flex items-center gap-3"><span aria-hidden="true">◷</span>Only <strong class="font-medium text-gray-700">9</strong> left in stock</p>
                    </div>

                    <div class="py-8">
                        <p class="mb-4 text-xs font-medium">Color: <span class="text-gray-500">Natural Mahogany</span></p>
                        <div class="flex items-center gap-3" aria-label="Available finishes">
                            @foreach ($colors as $index => $color)
                                <button type="button" class="h-7 w-7 rounded-full border-2 {{ $index === 0 ? 'border-white ring-1 ring-gray-400' : 'border-transparent' }}" style="background-color: {{ $color }}" aria-label="Choose color {{ $index + 1 }}"></button>
                            @endforeach
                            <span class="text-[10px] text-gray-400">+ more</span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <p class="mb-3 text-xs font-medium">Quantity</p>
                        <div class="grid gap-3 sm:grid-cols-[150px_1fr_1fr]">
                            <div class="flex h-12 items-center justify-between bg-white px-4 text-sm">
                                <button type="button" aria-label="Decrease quantity" class="text-gray-500">−</button>
                                <span>1</span>
                                <button type="button" aria-label="Increase quantity" class="text-gray-500">+</button>
                            </div>
                            <button type="button" class="h-12 bg-brand-orange text-[11px] font-semibold uppercase tracking-wide text-white transition hover:bg-brand-orange-hover">Buy Now <span aria-hidden="true">🛒</span></button>
                            <button type="button" class="h-12 border border-gray-400 text-[11px] font-semibold uppercase tracking-wide transition hover:border-brand-dark hover:bg-brand-dark hover:text-white">Add to Cart ♡</button>
                        </div>
                    </div>

                    <div class="mb-8 space-y-3 text-xs text-gray-500">
                        <p>◉&nbsp; Get it between: <strong class="font-medium text-gray-700">Dec 3 - Dec 12, 2025</strong></p>
                        <p>♧&nbsp; Free Shipping &amp; Returns: <strong class="font-medium text-gray-700">On all orders over 50,000 LKR</strong></p>
                    </div>

                    <div class="border-t border-gray-300">
                        <details class="group border-b border-gray-300 py-5" open>
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium [&::-webkit-details-marker]:hidden">Specs &amp; Info <span class="text-gray-400 group-open:rotate-180">⌄</span></summary>
                            <p class="pt-4 text-xs leading-6 text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.</p>
                        </details>
                        <details class="group border-b border-gray-300 py-5">
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium [&::-webkit-details-marker]:hidden">Product Details <span class="text-gray-400 group-open:rotate-180">⌄</span></summary>
                            <p class="pt-4 text-xs leading-6 text-gray-500">Solid mahogany frame, handwoven cane backrest, and a carefully finished natural surface.</p>
                        </details>
                        <details class="group border-b border-gray-300 py-5">
                            <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium [&::-webkit-details-marker]:hidden">Return &amp; Exchanges <span class="text-gray-400 group-open:rotate-180">⌄</span></summary>
                            <p class="pt-4 text-xs leading-6 text-gray-500">Returns and exchanges are accepted in accordance with our store policy.</p>
                        </details>
                    </div>

                    <div class="my-8 flex flex-col items-center justify-center gap-3 bg-brand-dark px-6 py-7 text-white">
                        @include('partials.payment-logos')
                        <p class="text-[10px] text-gray-400">Guarantee safe &amp; secure checkout</p>
                    </div>

                    <div class="flex flex-col gap-5 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">
                        <p><strong class="font-medium text-gray-700">Categories :</strong>&nbsp; Indoor, Outdoor</p>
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
                                <span class="text-4xl font-semibold">4.86</span>
                                <div>
                                    <p class="mb-2 tracking-[0.12em] text-amber-400">★★★★<span class="text-gray-300">★</span></p>
                                    <p class="text-[10px] text-gray-400">257 Reviews, 18 Q&amp;As</p>
                                </div>
                            </div>
                            <div class="grid gap-3">
                                <button type="button" class="bg-brand-orange px-7 py-3 text-[10px] font-semibold text-white">✎ &nbsp;WRITE A REVIEW</button>
                                <button type="button" class="border border-gray-400 px-7 py-3 text-[10px] font-semibold">ASK A QUESTION</button>
                            </div>
                        </div>

                        <div class="flex gap-6 border-b border-gray-300 py-5 text-[11px]">
                            <button type="button" class="rounded-full bg-gray-200 px-4 py-2">Reviews (257)</button>
                            <button type="button" class="px-4 py-2 text-gray-500 underline">Questions (8)</button>
                        </div>

                        <article class="border-b border-gray-300 py-8">
                            <div class="mb-4 flex items-start gap-4">
                                <img src="{{ asset('images/product/reviewer.webp') }}" alt="Thomas S." class="h-12 w-12 rounded-full object-cover">
                                <div>
                                    <p class="mb-1 text-amber-400">★★★★<span class="text-gray-300">★</span> <span class="ml-2 text-[10px] text-gray-400">5 Days ago</span></p>
                                    <p class="text-xs font-semibold">THOMAS S.</p>
                                    <p class="text-[10px] text-gray-400">/ Colombo, SL</p>
                                </div>
                            </div>
                            <h3 class="mb-3 text-sm font-semibold">Handicraft Wooden Chair</h3>
                            <p class="text-xs leading-6 text-gray-500">I recently tried out a wooden chair and wanted to share my thoughts. The design is sleek and the light wood finish adds a nice touch to any room. However, I found that the seat could use a bit more cushioning for comfort during long sitting sessions. Overall, it’s a stylish piece, but a little extra padding would make it perfect!</p>
                        </article>

                        <article class="border-b border-gray-300 py-8">
                            <div class="mb-4 flex items-start gap-4">
                                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-fuchsia-200 text-sm font-semibold">D</span>
                                <div>
                                    <p class="mb-1 text-amber-400">★★★★<span class="text-gray-300">★</span> <span class="ml-2 text-[10px] text-gray-400">5 Days ago</span></p>
                                    <p class="text-xs font-semibold">DANUSHKA V.</p>
                                    <p class="text-[10px] text-gray-400">/ Colombo, SL</p>
                                </div>
                            </div>
                            <h3 class="mb-3 text-sm font-semibold">Handicraft Wooden Chair</h3>
                            <p class="mb-5 text-xs leading-6 text-gray-500">I tried a wooden chair and wanted to share my thoughts. The design is sleek, but the seat needs more cushioning for comfort. It’s stylish, but test it to see if it meets your needs.</p>
                            <div class="flex gap-3">
                                <img src="{{ asset('images/product/review-2.webp') }}" alt="Customer photo of the chair" class="h-32 w-28 object-cover">
                                <img src="{{ asset('images/product/review-1.webp') }}" alt="Customer photo of cane furniture" class="h-32 w-48 object-cover">
                            </div>
                        </article>

                        <div class="pt-8 text-center">
                            <button type="button" class="bg-brand-orange px-8 py-4 text-[10px] font-semibold text-white">VIEW MORE</button>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>

    <section class="product-lifestyle site-panel site-panel--section grid min-h-[600px] grid-cols-2 gap-1 bg-white lg:min-h-[760px]" data-lifestyle-gallery aria-label="Handicraft chair lifestyle gallery">
        <figure class="product-lifestyle__panel min-h-[360px]" tabindex="0">
            <img src="{{ asset('images/product/lifestyle-pool.webp') }}" alt="Chair beside a tropical pool" class="product-lifestyle__image">
            <figcaption class="sr-only">Tropical poolside living</figcaption>
        </figure>
        <figure class="product-lifestyle__panel min-h-[360px]" tabindex="0">
            <img src="{{ asset('images/product/lifestyle-green.webp') }}" alt="Chair in a green seasonal setting" class="product-lifestyle__image">
            <figcaption class="sr-only">Rich botanical greens</figcaption>
        </figure>
        <figure class="product-lifestyle__panel col-span-2 min-h-[360px]" tabindex="0">
            <img src="{{ asset('images/product/lifestyle-yellow.webp') }}" alt="Chair in a warm yellow interior" class="product-lifestyle__image">
            <figcaption class="sr-only">Warm golden interior</figcaption>
        </figure>
        <figure class="product-lifestyle__panel product-lifestyle__panel--featured is-active col-span-2 min-h-[480px]" tabindex="0">
            <img src="{{ asset('images/product/lifestyle-main-clean.webp') }}" alt="Cane-backed chair styled in a calm living room" class="product-lifestyle__image">
            <figcaption class="sr-only">Cane-backed chair in a calm living room</figcaption>
        </figure>
        <figure class="product-lifestyle__panel col-span-2 min-h-[360px]" tabindex="0">
            <img src="{{ asset('images/product/lifestyle-peach.webp') }}" alt="Chair against a warm peach background" class="product-lifestyle__image">
            <figcaption class="sr-only">Soft peach interior</figcaption>
        </figure>
    </section>

    <section class="bg-white py-20 sm:py-28 lg:py-36">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-wide text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Our Products</p>
            <h2 class="mb-14 text-3xl font-medium tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Discover similar <span class="text-gray-400">products</span></h2>
            <div class="grid gap-x-7 gap-y-14 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $index => $product)
                    <article class="group">
                        <a href="{{ route('product.show') }}" class="relative mb-5 block aspect-[2/3] overflow-hidden bg-gray-100">
                            <img src="{{ asset('images/product/' . $product['image']) }}" alt="Handicraft wooden chair {{ $index + 1 }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]">
                            <span class="absolute left-4 top-4 bg-white px-3 py-2 text-[9px] font-semibold shadow-sm"><span class="text-brand-orange">★</span>&nbsp; 3 Stars,&nbsp; 16 Reviews</span>
                        </a>
                        <h3 class="mb-3 text-sm font-semibold">Handicraft Wooden Chairs</h3>
                        <div class="mb-3 flex items-center gap-2">
                            @foreach ($colors as $color)
                                <span class="h-4 w-4 rounded-full border border-black/5" style="background-color: {{ $color }}"></span>
                            @endforeach
                            <span class="text-[10px] text-gray-400">+ more</span>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="text-lg font-semibold">LKR 9,000.00</span>
                            <span class="text-[10px] text-gray-400 line-through">{{ $product['oldPrice'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="contact" class="site-panel site-panel--contact grid min-h-[535px] grid-cols-1 overflow-hidden bg-brand-dark lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[535px]">
            <img src="{{ asset('images/product/contact.webp') }}" alt="Relaxed tropical living space" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-brand-dark/90"></div>
        </div>
        <div class="flex items-center px-8 py-16 sm:px-14 lg:px-20 xl:px-28">
            <div class="max-w-lg">
                <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase text-gray-300 before:block before:h-px before:w-10 before:bg-gray-400">Contact Us</p>
                <h2 class="mb-9 text-4xl font-medium leading-tight tracking-[-0.03em] text-white sm:text-5xl lg:text-[55px]">Your dream space<br><span class="text-gray-500">starts here...!</span></h2>
                <a href="mailto:hello@furniturehub.com" class="inline-block bg-brand-orange px-9 py-4 text-[11px] font-semibold text-white transition hover:bg-brand-orange-hover">CONTACT US NOW</a>
            </div>
        </div>
    </section>

    @include('partials.site-footer', ['newsletterId' => 'product-newsletter-email'])
</body>
</html>
