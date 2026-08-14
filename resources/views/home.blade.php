<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Furniture Hub creates considered furniture, custom interiors, and enduring spaces for modern living.">
    <title>Furniture Hub | Designer Furniture for Modern Living</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $products = [
            'product-1.webp', 'product-2.webp', 'product-3.webp', 'product-4.webp',
            'product-5.webp', 'product-6.webp', 'product-7.webp', 'product-8.webp',
        ];

        $swatches = [
            'product-swatch--clay', 'product-swatch--sage', 'product-swatch--forest',
            'product-swatch--brick', 'product-swatch--stone',
        ];

        $expertise = [
            ['image' => 'expertise-1.webp', 'title' => 'Renovating and remodeling', 'description' => 'From simple repairs to complete makeovers, we give your furniture a second life.'],
            ['image' => 'expertise-2.webp', 'title' => 'Custom design consultation', 'description' => 'Tailored ideas, crafted to fit your home. Let’s turn your vision into furniture.'],
            ['image' => 'expertise-3.webp', 'title' => 'Space planning and layout', 'description' => 'Smart layouts that maximize comfort and flow, making every room work beautifully.'],
            ['image' => 'expertise-4.webp', 'title' => '3D design visualization', 'description' => 'Preview your space in lifelike 3D before making decisions. Explore layouts, colors, and styles.'],
        ];

        $projects = [
            ['image' => 'project-1.webp', 'category' => 'Furniture & Decor', 'title' => 'Transforming spaces, elevating lifestyles'],
            ['image' => 'project-2.webp', 'category' => 'Custom Design', 'title' => 'Where elegance meets functionality'],
            ['image' => 'project-3.webp', 'category' => 'Furniture & Decor', 'title' => 'Bringing beauty and balance to every room'],
        ];
    @endphp

    <section class="site-panel site-panel--section home-hero relative overflow-hidden bg-neutral-800">
        <img src="{{ asset('images/home/hero.webp') }}" alt="Furniture Hub tropical living room collection" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-black/55 via-black/20 to-transparent"></div>

        @include('partials.site-header', ['activePage' => 'home'])

        <div class="home-hero__content absolute inset-0 mx-auto flex h-full w-full max-w-[1600px] flex-col justify-end px-6 pt-28 text-white sm:px-10 lg:px-14">
            <div class="max-w-3xl">
                <p class="mb-5 text-[11px] font-semibold uppercase tracking-[0.14em] text-white/85">Best Collections / Unique Range</p>
                <h1 class="mb-6 text-4xl font-medium leading-[1.04] tracking-[-0.045em] sm:text-5xl lg:text-[68px]">
                    <span class="font-normal">Designer</span> <strong class="font-bold">FURNITURE</strong><br>
                    <strong class="font-bold">MODERN</strong> <span class="font-normal">Living</span>
                </h1>
                <p class="mb-9 max-w-xl text-sm leading-7 text-white/85">When a finished piece expresses our creativity, either through the natural beauty of the wood, the design or the marks of shaping.</p>
                <a href="{{ route('shop') }}" class="inline-block bg-brand-orange px-8 py-4 text-[11px] font-semibold uppercase tracking-wide text-white transition hover:bg-brand-orange-hover">Explore Collection</a>
            </div>
        </div>

        <nav class="absolute bottom-0 left-0 right-0 z-10 border-t border-white/30 bg-black/20 text-white backdrop-blur-sm" aria-label="Collection categories">
            <div class="mx-auto grid max-w-[1600px] grid-cols-1 px-6 sm:px-10 md:grid-cols-3 lg:px-14">
                @foreach ([
                    ['label' => 'Designer Furniture', 'href' => route('shop')],
                    ['label' => 'Space Transformation', 'href' => route('projects')],
                    ['label' => 'Custom Design', 'href' => route('contact')],
                ] as $index => $category)
                    <a href="{{ $category['href'] }}" class="flex items-center justify-between border-b border-white/20 py-7 text-[11px] font-semibold uppercase tracking-wide transition hover:text-brand-orange md:border-b-0 md:px-8 md:first:pl-0 md:last:pr-0">
                        <span class="{{ $index === 0 ? 'border-b border-white pb-1' : '' }}">{{ $category['label'] }}</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        </nav>
    </section>

    <main class="bg-white py-24 sm:py-32 lg:py-40">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <div class="mb-14 flex flex-col gap-8 md:flex-row md:items-end md:justify-between lg:mb-20">
                <div>
                    <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Our Products</p>
                    <h2 class="text-3xl font-medium tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Discover more <span class="text-gray-400">for you</span></h2>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-[11px] font-semibold tracking-wide">
                    <button type="button" class="border-b border-brand-dark pb-1">NEW ARRIVAL</button>
                    <span class="text-gray-300">/</span>
                    <button type="button" class="text-gray-500 transition hover:text-brand-dark">BEST SELLING</button>
                    <span class="text-gray-300">/</span>
                    <button type="button" class="text-gray-500 transition hover:text-brand-dark">ALL</button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-x-5 gap-y-14 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-10 xl:gap-y-20">
                @foreach ($products as $index => $image)
                    <article class="group">
                        <a href="{{ route('shop') }}" class="relative mb-5 block aspect-[2/3] overflow-hidden bg-gray-100" aria-label="View Handicraft Wooden Chairs">
                            <img src="{{ asset('images/home/' . $image) }}" alt="Handicraft wooden chair {{ $index + 1 }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]" loading="{{ $index < 4 ? 'eager' : 'lazy' }}">
                            <span class="absolute left-5 top-5 flex items-center gap-2 bg-white px-4 py-2.5 text-[10px] font-semibold text-gray-700 shadow-sm">
                                <svg class="h-3.5 w-3.5 text-brand-orange" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                3 Stars,&nbsp; 16 Reviews
                            </span>
                        </a>
                        <h3 class="mb-3 text-sm font-semibold">Handicraft Wooden Chairs</h3>
                        <div class="mb-3 flex items-center gap-2" aria-label="Available in five colors">
                            @foreach ($swatches as $swatch)
                                <span class="{{ $swatch }} h-4 w-4 rounded-full border border-black/5"></span>
                            @endforeach
                            <span class="ml-0.5 text-[10px] text-gray-400">+ more</span>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="text-lg font-semibold tracking-[-0.02em]">LKR 9,000.00</span>
                            <span class="text-[10px] text-gray-400 line-through">LKR 10,000.00</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </main>

    <section class="site-panel site-panel--section overflow-hidden bg-brand-dark text-white">
        <div class="site-mosaic grid min-h-[650px] grid-cols-1 lg:grid-cols-[55%_45%]">
            <div class="group relative min-h-[460px] overflow-hidden lg:min-h-[650px]">
                <img src="{{ asset('images/home/quality.webp') }}" alt="Furniture Hub craftsmen at work" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 flex items-center justify-center bg-black/10">
                    <button type="button" class="flex h-16 w-16 items-center justify-center rounded-full border border-white/80 bg-white/15 text-white backdrop-blur-sm transition group-hover:scale-110" aria-label="Play craftsmanship video">
                        <svg class="ml-1 h-5 w-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center bg-brand-dark px-8 py-16 sm:px-14 lg:px-20 xl:px-28">
                <div class="max-w-lg">
                    <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase text-gray-300 before:block before:h-px before:w-10 before:bg-gray-400">Quality That Endures</p>
                    <h2 class="mb-8 text-4xl font-medium leading-tight tracking-[-0.03em] sm:text-5xl">We know how to<br>deliver <span class="text-gray-500">your vision</span></h2>
                    <p class="mb-9 text-sm leading-7 text-gray-400">Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                    <a href="{{ route('services') }}" class="inline-block bg-brand-orange px-8 py-4 text-[11px] font-semibold uppercase text-white transition hover:bg-brand-orange-hover">Explore More</a>
                </div>
            </div>
        </div>

        <div class="site-mosaic grid grid-cols-1 md:grid-cols-3">
            @foreach ([
                ['image' => 'category-trends.webp', 'eyebrow' => 'Inspired by Today:', 'title' => 'Trends/Style'],
                ['image' => 'category-craft.webp', 'eyebrow' => 'In-Depth Details:', 'title' => 'Craftsmanship'],
                ['image' => 'category-materials.webp', 'eyebrow' => 'Materials That Matter:', 'title' => 'Materials & Care'],
            ] as $category)
                <a href="{{ route('news') }}" class="group relative min-h-[330px] overflow-hidden">
                    <img src="{{ asset('images/home/' . $category['image']) }}" alt="{{ $category['title'] }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent"></div>
                    <div class="absolute bottom-8 left-8 right-8 text-white">
                        <p class="mb-2 text-[11px] text-white/75">{{ $category['eyebrow'] }}</p>
                        <div class="flex items-center justify-between"><h3 class="text-xl font-medium">{{ $category['title'] }}</h3><span aria-hidden="true">↗</span></div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="site-panel site-panel--section bg-brand-news-bg py-24 sm:py-32 lg:py-40">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Our Expertise</p>
            <h2 class="mb-16 max-w-3xl text-3xl font-medium leading-tight tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Curating the perfect pieces<br>to <span class="text-gray-400">complete your space</span></h2>
            <div class="grid border-y border-gray-300 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($expertise as $item)
                    <article class="flex flex-col border-b border-gray-300 px-6 py-10 last:border-b-0 sm:border-r sm:[&:nth-child(2)]:border-r-0 lg:border-b-0 lg:[&:nth-child(2)]:border-r lg:last:border-r-0">
                        <div class="mb-8 flex h-52 items-center justify-center">
                            <img src="{{ asset('images/home/' . $item['image']) }}" alt="" class="h-full w-full object-contain" loading="lazy">
                        </div>
                        <h3 class="mb-4 text-lg font-semibold leading-6">{{ $item['title'] }}</h3>
                        <p class="text-xs leading-6 text-gray-500">{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-24 sm:py-32 lg:py-40">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <div class="mb-14 flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Featured Projects</p>
                    <h2 class="text-3xl font-medium leading-tight tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Experience the art of<br><span class="text-gray-400">interior design</span></h2>
                </div>
                <a href="{{ route('projects') }}" class="inline-block self-start bg-brand-orange px-8 py-4 text-[11px] font-semibold uppercase text-white transition hover:bg-brand-orange-hover sm:self-auto">All Projects</a>
            </div>
            <div class="grid gap-10 md:grid-cols-3">
                @foreach ($projects as $project)
                    <article class="group">
                        <a href="{{ route('projects') }}" class="mb-6 block aspect-[4/5] overflow-hidden bg-gray-100">
                            <img src="{{ asset('images/home/' . $project['image']) }}" alt="{{ $project['title'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]" loading="lazy">
                        </a>
                        <p class="mb-3 text-[10px] uppercase tracking-[0.12em] text-gray-400">{{ $project['category'] }}</p>
                        <a href="{{ route('projects') }}" class="flex items-end justify-between gap-4 border-b border-gray-300 pb-5">
                            <h3 class="text-lg font-semibold leading-6 transition group-hover:text-brand-orange">{{ $project['title'] }}</h3>
                            <span class="text-lg" aria-hidden="true">↗</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="site-panel site-panel--section site-mosaic grid min-h-[650px] grid-cols-1 bg-brand-dark text-white lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[480px] overflow-hidden lg:min-h-[650px]">
            <img src="{{ asset('images/home/product-1.webp') }}" alt="Handcrafted chair beside a window" class="absolute inset-0 h-full w-full object-cover object-center">
        </div>
        <div class="flex items-center bg-brand-dark px-8 py-16 sm:px-14 lg:px-20 xl:px-28">
            <div class="max-w-lg">
                <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase text-gray-300 before:block before:h-px before:w-10 before:bg-gray-400">Testimonials</p>
                <h2 class="mb-8 text-4xl font-medium tracking-[-0.03em]">What our <span class="text-gray-500">clients say</span></h2>
                <blockquote class="mb-10 text-sm leading-7 text-gray-400">“Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.”</blockquote>
                <div class="flex items-center gap-4">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-200 text-sm font-bold text-brand-dark">KP</span>
                    <div><p class="text-sm font-medium">Kumara Peiris</p><p class="mt-1 text-xs text-gray-500">Colombo, Sri Lanka</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="site-panel site-panel--section bg-brand-news-bg py-24 sm:py-28 lg:py-32">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">News</p>
            <h2 class="mb-16 max-w-3xl text-3xl font-medium leading-tight tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Latest news, and inspirations<br>from our <span class="text-gray-400">design team</span></h2>
            <div class="grid gap-12 md:grid-cols-3 md:gap-8 lg:gap-14">
                @for ($i = 0; $i < 3; $i++)
                    <article class="group">
                        <p class="mb-4 text-[10px] uppercase tracking-[0.12em] text-gray-400">August 09, 2025</p>
                        <a href="{{ route('news') }}" class="flex items-end justify-between gap-5 border-b border-gray-400 pb-5">
                            <h3 class="text-lg font-semibold leading-6 transition group-hover:text-brand-orange">Furniture: How we make each<br>piece unique</h3><span class="text-xl" aria-hidden="true">↗</span>
                        </a>
                        <p class="pt-5 text-xs leading-6 text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.</p>
                    </article>
                @endfor
            </div>
        </div>
    </section>

    <section id="contact" class="site-panel site-panel--contact grid min-h-[535px] grid-cols-1 overflow-hidden bg-brand-dark lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[535px]">
            <img src="{{ asset('images/home/contact.webp') }}" alt="Relaxed Furniture Hub living space" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-brand-dark/80"></div>
        </div>
        <div class="flex items-center px-8 py-16 sm:px-14 lg:px-20 xl:px-28">
            <div class="max-w-lg">
                <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase text-gray-300 before:block before:h-px before:w-10 before:bg-gray-400">Contact Us</p>
                <h2 class="mb-9 text-4xl font-medium leading-tight tracking-[-0.03em] text-white sm:text-5xl lg:text-[55px]">Your dream space<br><span class="text-gray-500">starts here...!</span></h2>
                <a href="{{ route('contact') }}" class="inline-block bg-brand-orange px-9 py-4 text-[11px] font-semibold text-white transition hover:bg-brand-orange-hover">CONTACT US NOW</a>
            </div>
        </div>
    </section>

    @include('partials.site-footer', ['newsletterId' => 'home-newsletter-email'])
</body>
</html>
