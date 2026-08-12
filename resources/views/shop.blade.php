<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse handcrafted furniture created for modern living at Furniture Hub.">
    <title>Shop | Furniture Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $products = [
            ['image' => 'product-1.webp', 'oldPrice' => 'LKR 9,500.00'],
            ['image' => 'product-2.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-3.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-4.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-5.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-6.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-7.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-8.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-5.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-6.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-7.webp', 'oldPrice' => 'LKR 10,000.00'],
            ['image' => 'product-8.webp', 'oldPrice' => 'LKR 10,000.00'],
        ];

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

        @include('partials.site-header', ['activePage' => 'shop', 'contactHref' => '#contact'])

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
                <label class="flex items-center gap-5 text-xs text-gray-400">
                    <span>Sort by</span>
                    <span class="relative">
                        <select class="appearance-none border border-gray-200 bg-white py-3 pl-4 pr-10 text-xs font-semibold text-brand-dark outline-none transition focus:border-brand-orange" aria-label="Sort products by category">
                            <option>Categories</option>
                            <option>Living room</option>
                            <option>Dining room</option>
                            <option>Outdoor</option>
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-3 w-3 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </label>
            </div>

            <div class="grid grid-cols-1 gap-x-5 gap-y-14 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-10 xl:gap-y-[74px]">
                @foreach ($products as $index => $product)
                    <article class="group">
                        <a href="{{ route('product.show') }}" class="relative mb-5 block aspect-[2/3] overflow-hidden bg-gray-100" aria-label="View Handicraft Wooden Chairs">
                            <img src="{{ asset('images/shop/' . $product['image']) }}" alt="Handicraft wooden chair {{ $index + 1 }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]" loading="{{ $index < 4 ? 'eager' : 'lazy' }}">
                            <span class="absolute left-5 top-5 flex items-center gap-2 bg-white px-4 py-2.5 text-[10px] font-semibold text-gray-700 shadow-sm sm:left-6 sm:top-6">
                                <svg class="h-3.5 w-3.5 text-brand-orange" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>3 Stars,&nbsp; 16 Reviews</span>
                            </span>
                        </a>
                        <h2 class="mb-3 text-[14px] font-semibold">Handicraft Wooden Chairs</h2>
                        <div class="mb-3 flex items-center gap-2" aria-label="Available in five colors">
                            @foreach ($swatches as $color)
                                <span class="{{ $color }} h-4 w-4 rounded-full border border-black/5"></span>
                            @endforeach
                            <span class="ml-0.5 text-[10px] text-gray-400">+ more</span>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="text-lg font-semibold tracking-[-0.02em]">LKR 9,000.00</span>
                            <span class="text-[10px] text-gray-400 line-through">{{ $product['oldPrice'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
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

    <footer class="site-panel site-panel--footer bg-brand-dark px-5 pb-8 pt-16 text-white sm:px-8 lg:px-12 lg:pt-24">
        <div class="mx-auto max-w-[1600px]">
            <div class="mb-16 flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between lg:mb-20">
                <a href="{{ route('home') }}" class="flex flex-col leading-none" aria-label="Furniture Hub home">
                    <span class="text-3xl font-bold tracking-[0.15em]">FURNITURE</span>
                    <span class="mt-1 text-base font-semibold tracking-[0.34em]">HUB.</span>
                </a>
                <div class="flex items-center gap-3">
                    @foreach (['twitter', 'facebook', 'youtube', 'instagram'] as $social)
                        <a href="#" aria-label="{{ ucfirst($social) }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-dark transition hover:bg-brand-orange hover:text-white">
                            @if ($social === 'twitter')
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                            @elseif ($social === 'facebook')
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                            @elseif ($social === 'youtube')
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33zM9.75 15.02V8.48l5.75 3.27-5.75 3.27z"/></svg>
                            @else
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-12 pb-16 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-5">
                    <h3 class="mb-5 text-sm font-medium">Sign up for Exclusive News</h3>
                    <p class="mb-10 text-xs text-gray-400">Stay connected with us and never miss a beat.</p>
                    <form class="max-w-[510px]" action="#" method="post">
                        <label for="newsletter-email" class="sr-only">Your email address</label>
                        <div class="flex border-b border-gray-500">
                            <input id="newsletter-email" type="email" placeholder="Your email address" class="min-w-0 flex-1 bg-transparent py-3 text-xs text-white outline-none placeholder:text-gray-400">
                            <button type="submit" class="flex items-center gap-2 py-3 text-xs text-white transition hover:text-brand-orange">Subscribe <span aria-hidden="true">↗</span></button>
                        </div>
                    </form>
                    <p class="mt-4 text-[10px] text-gray-500">By Submitting the form you agree with our <a href="#" class="underline hover:text-white">Terms &amp; Conditions</a></p>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="mb-6 text-sm font-medium">Store</h3>
                    <address class="space-y-4 text-xs not-italic leading-6 text-gray-400">
                        <a href="tel:0112632095" class="block hover:text-white">0112632095</a>
                        <a href="mailto:hello@furniturehub.com" class="block hover:text-white">hello@furniturehub.com</a>
                        <p>No. 07, Sangabo Mawatha,<br>Borupana Road, Ratmalana,<br>Sri Lanka.</p>
                    </address>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="mb-6 text-sm font-medium">Company</h3>
                    <ul class="space-y-4 text-xs text-gray-400">
                        <li><a href="{{ route('about') }}" class="hover:text-white">About</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:text-white">Our Shop</a></li>
                        <li><a href="#" class="hover:text-white">Projects</a></li>
                        <li><a href="#" class="hover:text-white">News</a></li>
                        <li><a href="#" class="hover:text-white">Testimonials</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="mb-6 text-sm font-medium">Store</h3>
                    <ul class="space-y-4 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white">Help &amp; Faqs</a></li>
                        <li><a href="#" class="hover:text-white">Return Policy</a></li>
                        <li><a href="#" class="hover:text-white">Coming Soon</a></li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-6 border-t border-gray-600 py-7 text-[10px] text-gray-400 lg:flex-row lg:items-center lg:justify-between">
                <p>&copy; Furniture Hub {{ now()->year }}. All rights reserved</p>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    <span>&bull; &nbsp;Designed by <strong class="text-teal-500">7needle</strong></span>
                    <a href="#" class="hover:text-white">&bull; &nbsp;Terms &amp; Conditions</a>
                    <a href="#" class="hover:text-white">&bull; &nbsp;Privacy Policy</a>
                    <a href="#" class="hover:text-white">&bull; &nbsp;Cookies</a>
                </div>
                @include('partials.payment-logos')
            </div>
        </div>
    </footer>
</body>
</html>
