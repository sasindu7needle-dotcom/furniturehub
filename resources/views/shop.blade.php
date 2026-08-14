<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse handcrafted furniture created for modern living at Furniture Hub.">
    <title>Shop | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $swatches = [
            'product-swatch--clay',
            'product-swatch--sage',
            'product-swatch--forest',
            'product-swatch--brick',
            'product-swatch--stone',
        ];
    @endphp

    <section class="site-panel site-panel--section relative min-h-[500px] overflow-hidden bg-neutral-800 lg:min-h-[535px]">
        <img src="{{ asset('images/shop/hero.webp') }}" alt="Furniture Hub outdoor collection" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-black/40"></div>

        @include('partials.site-header', ['activePage' => 'shop'])

        <div class="relative z-10 mx-auto flex min-h-[390px] w-full max-w-[1600px] flex-col justify-end px-6 pb-12 pt-24 text-white sm:px-8 lg:min-h-[405px] lg:px-14 lg:pb-20">
            <p class="mb-4 text-[11px] font-medium uppercase tracking-[0.12em] text-white/85">Shop</p>
            <div class="grid items-end gap-6 md:grid-cols-2 md:gap-16">
                <h1 class="max-w-[600px] text-4xl font-medium leading-tight tracking-[-0.03em] sm:text-5xl lg:text-[58px]">We create things that<br class="hidden sm:block"> matter</h1>
                <p class="max-w-[620px] pb-1 text-sm leading-6 text-white/90 md:justify-self-end lg:text-[15px]">To redefine modern architecture by creating inspiring, sustainable, and functional spaces that shape the future.</p>
            </div>
        </div>
    </section>

    <main class="py-20 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-[1600px] px-5 sm:px-8 lg:px-12">
            <div class="mb-14 flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between lg:mb-[72px]">
                <div class="flex flex-wrap items-center gap-4 text-[11px] font-semibold tracking-wide sm:gap-5">
                    <button type="button" class="border-b border-brand-dark pb-1 text-brand-dark">NEW ARRIVAL</button>
                    <span class="text-gray-300">/</span>
                    <button type="button" class="text-gray-500 transition hover:text-brand-dark">BEST SELLING</button>
                    <span class="text-gray-300">/</span>
                    <button type="button" class="text-gray-500 transition hover:text-brand-dark">ALL</button>
                </div>
                <form action="{{ route('shop') }}" method="get" class="flex items-center gap-5 text-xs text-gray-400">
                    <span>Sort by</span>
                    <span class="relative">
                        <select name="category" onchange="this.form.submit()" class="appearance-none border border-gray-200 bg-white py-3 pl-4 pr-10 text-xs font-semibold text-brand-dark outline-none transition focus:border-brand-orange" aria-label="Filter products by category">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($selectedCategory?->is($category))>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-3 w-3 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </form>
            </div>

            <div class="grid grid-cols-1 gap-x-5 gap-y-14 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-10 xl:gap-y-[74px]">
                @foreach ($products as $index => $product)
                    <article class="group">
                        <a href="{{ route('product.show', $product) }}" class="relative mb-5 block aspect-[2/3] overflow-hidden bg-gray-100" aria-label="View {{ $product->name }}">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]" loading="{{ $index < 4 ? 'eager' : 'lazy' }}">
                            <span class="absolute left-5 top-5 flex items-center gap-2 bg-white px-4 py-2.5 text-[10px] font-semibold text-gray-700 shadow-sm sm:left-6 sm:top-6">
                                <span>{{ $product->category->name }}</span>
                            </span>
                        </a>
                        <h2 class="mb-3 text-[14px] font-semibold">{{ $product->name }}</h2>
                        <div class="mb-3 flex items-center gap-2" aria-label="Available in five colors">
                            @foreach ($swatches as $color)
                                <span class="{{ $color }} h-4 w-4 rounded-full border border-black/5"></span>
                            @endforeach
                            <span class="ml-0.5 text-[10px] text-gray-400">+ more</span>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="text-lg font-semibold tracking-[-0.02em]">LKR {{ number_format((float) $product->price, 2) }}</span>
                            @if ($product->compare_at_price)<span class="text-[10px] text-gray-400 line-through">LKR {{ number_format((float) $product->compare_at_price, 2) }}</span>@endif
                        </div>
                    </article>
                @endforeach
            </div>
            @if ($products->isEmpty())
                <div class="border border-gray-200 px-6 py-16 text-center">
                    <p class="text-lg font-medium">No products in this category yet.</p>
                    <p class="mt-3 text-xs text-gray-500">New products assigned to {{ $selectedCategory?->name }} will appear here.</p>
                </div>
            @endif
        </div>
    </main>

    <section id="contact" class="site-panel site-panel--contact grid min-h-[500px] grid-cols-1 overflow-hidden bg-brand-dark lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[535px]">
            <img src="{{ asset('images/shop/contact.webp') }}" alt="A calm furniture-filled living space" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-brand-dark/80"></div>
        </div>
        <div class="flex items-center px-8 py-16 sm:px-14 lg:px-20 xl:px-28">
            <div class="max-w-lg">
                <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase text-gray-300 before:block before:h-px before:w-10 before:bg-gray-400">Contact Us</p>
                <h2 class="mb-9 text-4xl font-medium leading-tight tracking-[-0.03em] text-white sm:text-5xl lg:text-[55px]">Your dream space<br><span class="text-gray-500">starts here...!</span></h2>
                <a href="mailto:hello@furniturehub.com" class="inline-block bg-brand-orange px-9 py-4 text-[11px] font-semibold text-white transition hover:bg-brand-orange-hover">CONTACT US NOW</a>
            </div>
        </div>
    </section>

    @include('partials.site-footer', ['newsletterId' => 'shop-newsletter-email'])
</body>
</html>
