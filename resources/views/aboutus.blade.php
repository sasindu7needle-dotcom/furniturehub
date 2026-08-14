<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover Furniture Hub's culture, values, craftsmanship, and approach to considered furniture design.">
    <title>About Us | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    <section class="site-panel site-panel--section relative min-h-[590px] overflow-hidden bg-neutral-800 lg:min-h-[760px]">
        <img src="{{ asset('images/about/hero.webp') }}" alt="Furniture Hub restaurant interior" class="absolute inset-0 h-full w-full object-cover object-[center_48%]">
        <div class="absolute inset-0 bg-black/35"></div>

        @include('partials.site-header', ['activePage' => 'about'])

        <div class="absolute inset-0 mx-auto flex h-full w-full max-w-[1600px] flex-col justify-end px-6 pb-16 pt-28 text-white sm:px-10 lg:px-14 lg:pb-28">
            <p class="mb-5 text-[11px] font-medium uppercase tracking-[0.14em] text-white/80">About</p>
            <h1 class="max-w-2xl text-4xl font-medium leading-[1.08] tracking-[-0.035em] sm:text-5xl lg:text-[58px]">We create things that<br>matter</h1>
        </div>
    </section>

    <section class="site-panel site-panel--section bg-brand-dark py-16 text-white sm:py-20 lg:py-28">
        <div class="mx-auto grid max-w-[1600px] gap-12 px-6 sm:px-10 md:grid-cols-3 lg:gap-20 lg:px-14">
            <article>
                <h2 class="border-b border-white/55 pb-5 text-lg font-medium">Our Vision</h2>
                <p class="pt-5 text-xs leading-6 text-gray-400">To redefine modern architecture by creating inspiring, sustainable, and functional spaces that shape the future.</p>
            </article>
            <article>
                <h2 class="border-b border-white/55 pb-5 text-lg font-medium">Our Mission</h2>
                <p class="pt-5 text-xs leading-6 text-gray-400">To deliver innovative, client-focused architectural solutions that blend aesthetics, efficiency, and environmental responsibility.</p>
            </article>
            <article>
                <h2 class="border-b border-white/55 pb-5 text-lg font-medium">Core Value</h2>
                <p class="pt-5 text-xs leading-6 text-gray-400">To uphold innovation, sustainability, excellence, and collaboration in every project, ensuring timeless design and meaningful impact.</p>
            </article>
        </div>
    </section>

    <section class="bg-white py-24 sm:py-32 lg:py-44">
        <div class="mx-auto max-w-[960px] px-6 sm:px-10">
            <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Our Culture</p>
            <h2 class="mb-8 text-3xl font-medium leading-tight tracking-[-0.03em] sm:text-4xl lg:text-[48px]">Our purpose is to improve lives<br>through <span class="text-gray-400">what we do.</span></h2>
            <div class="space-y-7 text-sm leading-7 text-gray-500">
                <p>Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.</p>
                <blockquote class="mx-auto max-w-2xl border-l border-brand-orange py-1 pl-6 text-base italic leading-7 text-gray-600">“Tristique quam velit sit luctus. Pretium nec amet, amet habitasse diam. Nulla faucibus ac magna vestibulum. Tincidunt placerat.”</blockquote>
                <p>Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.</p>
            </div>
        </div>
    </section>

    <section class="site-panel site-panel--section site-mosaic grid min-h-[720px] grid-cols-1 bg-white md:grid-cols-12">
        <div class="group relative min-h-[520px] overflow-hidden md:col-span-6 md:min-h-[720px]">
            <img src="{{ asset('images/about/gallery-1.webp') }}" alt="Warm restaurant dining area" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.025]">
        </div>
        <div class="group relative min-h-[440px] overflow-hidden md:col-span-3 md:min-h-[720px]">
            <img src="{{ asset('images/about/gallery-2.webp') }}" alt="Handcrafted dining chairs" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.025]">
        </div>
        <div class="site-mosaic grid min-h-[720px] md:col-span-3 md:grid-rows-2">
            <div class="group relative min-h-[350px] overflow-hidden">
                <img src="{{ asset('images/about/gallery-3.webp') }}" alt="Wooden cafe table and chairs" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.025]">
            </div>
            <div class="group relative min-h-[350px] overflow-hidden">
                <img src="{{ asset('images/about/gallery-4.webp') }}" alt="Outdoor coastal furniture" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.025]">
                <a href="{{ route('projects') }}" class="absolute bottom-7 right-7 flex h-16 w-16 items-center justify-center rounded-full border border-white/80 bg-black/20 text-[10px] font-medium text-white backdrop-blur-sm transition hover:bg-white hover:text-brand-dark">View All</a>
            </div>
        </div>
    </section>

    <section class="bg-white py-24 sm:py-32 lg:py-40">
        <div class="mx-auto max-w-[960px] px-6 sm:px-10">
            <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Why Us?</p>
            <h2 class="mb-8 text-3xl font-medium leading-tight tracking-[-0.03em] sm:text-4xl lg:text-[48px]">We conduct all business with the<br>highest <span class="text-gray-400">standards</span></h2>
            <div class="space-y-6 text-sm leading-7 text-gray-500">
                <p>Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.</p>
                <p>Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis. Korem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis.</p>
            </div>
        </div>
    </section>

    <section class="site-panel site-panel--section site-mosaic grid min-h-[620px] grid-cols-1 overflow-hidden bg-brand-dark text-white lg:grid-cols-12">
        <div class="relative min-h-[540px] overflow-hidden lg:col-span-6 lg:min-h-[620px]">
            <img src="{{ asset('images/about/feature-tailored.webp') }}" alt="Tailored furniture design interior" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-black/25"></div>
            <div class="absolute inset-0 flex items-center justify-center px-6">
                <div class="flex h-72 w-72 items-center justify-center rounded-full border border-dashed border-white/60 text-center sm:h-80 sm:w-80">
                    <div class="max-w-[220px]">
                        <h3 class="mb-4 text-sm font-medium">Tailored Design Solutions</h3>
                        <p class="text-xs leading-6 text-gray-300">Every project is customized to reflect your unique lifestyle and vision.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="site-mosaic grid min-h-[620px] lg:col-span-3 lg:grid-rows-2">
            <div class="relative min-h-[310px] overflow-hidden">
                <img src="{{ asset('images/about/feature-expertise.webp') }}" alt="Furniture Hub chair craftsmanship" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-black/25"></div>
                <div class="absolute bottom-8 left-8 right-8">
                    <h3 class="mb-2 text-sm font-medium">Proven Expertise</h3>
                    <p class="text-xs text-gray-300">A portfolio of diverse projects</p>
                </div>
            </div>
            <div class="flex min-h-[310px] flex-col justify-between bg-brand-dark p-8 lg:p-10">
                <div class="flex gap-1 text-yellow-400" aria-label="Four out of five stars">
                    @for ($i = 0; $i < 4; $i++)
                        <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                    <svg class="h-5 w-5 fill-none stroke-gray-500" stroke-width="1.5" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <div>
                    <h3 class="mb-3 text-sm font-medium">Client-Centered Approach</h3>
                    <p class="text-xs leading-6 text-gray-400">Your ideas and feedback guide us at every stage of the process.</p>
                </div>
            </div>
        </div>

        <div class="relative min-h-[620px] overflow-hidden lg:col-span-3">
            <img src="{{ asset('images/about/feature-ceo.webp') }}" alt="CEO of Furniture Hub" class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-b from-black/35 via-transparent to-black/45"></div>
            <blockquote class="absolute left-8 right-8 top-8 text-base font-medium italic leading-7">“We incorporate eco-conscious methods without compromising luxury”</blockquote>
            <div class="absolute bottom-8 left-8">
                <h3 class="text-sm font-medium">Client-Centered Approach</h3>
                <p class="mt-2 text-xs text-gray-300">CEO of Furniture Hub</p>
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
                            <h3 class="text-lg font-semibold leading-6 transition group-hover:text-brand-orange">Furniture: How we make each<br>piece unique</h3>
                            <span class="text-xl" aria-hidden="true">↗</span>
                        </a>
                        <p class="pt-5 text-xs leading-6 text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur tempus urna at turpis condimentum lobortis.</p>
                    </article>
                @endfor
            </div>
        </div>
    </section>

    <section id="contact" class="site-panel site-panel--contact grid min-h-[535px] grid-cols-1 overflow-hidden bg-brand-dark lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[535px]">
            <img src="{{ asset('images/about/contact.webp') }}" alt="Relaxed Furniture Hub living space" class="absolute inset-0 h-full w-full object-cover">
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

    @include('partials.site-footer', ['newsletterId' => 'about-newsletter-email'])
</body>
</html>
