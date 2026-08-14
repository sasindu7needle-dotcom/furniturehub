<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore Furniture Hub's renovation, custom design, space planning, and 3D visualization services.">
    <title>Services | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    <section class="site-panel site-panel--section relative min-h-[560px] overflow-hidden bg-brand-dark lg:min-h-[640px]">
        <img src="{{ asset('images/services/hero.webp') }}" alt="Warm dining room framed by an arched doorway" class="absolute inset-0 h-full w-full object-cover object-[center_47%]">
        <div class="absolute inset-0 bg-black/50"></div>

        @include('partials.site-header', ['activePage' => 'services'])

        <div class="absolute inset-x-0 bottom-0 mx-auto grid w-full max-w-[1600px] gap-8 px-6 pb-16 text-white sm:px-10 lg:grid-cols-2 lg:px-14 lg:pb-20">
            <div>
                <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.08em] text-white/85 before:block before:h-px before:w-10 before:bg-white/70">Services</p>
                <h1 class="max-w-xl text-4xl font-medium leading-[1.18] tracking-[-0.035em] sm:text-5xl lg:text-[58px]">Transforming to reflect<br class="hidden sm:block"> your unique style</h1>
            </div>
            <p class="max-w-lg self-end text-xs leading-6 text-white/90 lg:justify-self-end lg:pb-2">At Furniture Hub, we offer a range of premium architectural and design services tailored to meet your unique needs.</p>
        </div>
    </section>

    <main class="bg-white py-20 sm:py-28 lg:py-36">
        <div class="mx-auto max-w-[1600px] px-6 sm:px-10 lg:px-14">
            <section class="grid gap-8 border-b border-gray-200 py-12 first:pt-0 md:grid-cols-[1.25fr_1fr_170px] md:items-center lg:gap-16 lg:py-20">
                <div>
                    <p class="mb-5 text-2xl font-light text-gray-400">01</p>
                    <h2 class="text-xl font-medium tracking-[-0.02em] sm:text-2xl">Renovating and remodeling</h2>
                </div>
                <p class="max-w-sm text-xs leading-6 text-gray-500">From simple repairs to complete makeovers, we give your furniture a second life. From simple repairs to complete makeovers, we give your furniture a second life.</p>
                <img src="{{ asset('images/services/service.webp') }}" alt="Wooden dining chairs in a light-filled interior" class="h-40 w-full rounded object-cover object-[center_55%] md:h-40 md:w-40 md:justify-self-end">
            </section>

            <section class="my-12 overflow-hidden rounded bg-brand-dark text-white md:grid md:min-h-[350px] md:grid-cols-[1.25fr_1fr_0.9fr] lg:my-16">
                <div class="p-8 sm:p-10 lg:p-12">
                    <p class="mb-5 text-2xl font-light text-gray-500">02</p>
                    <h2 class="border-b border-gray-500 pb-5 text-xl font-medium tracking-[-0.02em] sm:text-2xl">Custom design consultation</h2>
                    <ul class="mt-7 space-y-4 text-[11px] text-gray-300">
                        <li class="flex items-start gap-3"><span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white text-[9px] font-bold text-brand-dark">✓</span>Structural assessment &amp; rehabilitation</li>
                        <li class="flex items-start gap-3"><span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white text-[9px] font-bold text-brand-dark">✓</span>Historic preservation &amp; heritage conservation</li>
                        <li class="flex items-start gap-3"><span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white text-[9px] font-bold text-brand-dark">✓</span>Workplace ergonomics &amp; residential comfort solutions</li>
                        <li class="flex items-start gap-3"><span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-white text-[9px] font-bold text-brand-dark">✓</span>Facade restoration &amp; material matching</li>
                    </ul>
                </div>
                <div class="flex flex-col justify-between gap-8 px-8 pb-10 sm:px-10 md:px-8 md:py-12 lg:px-12">
                    <p class="text-xs leading-6 text-gray-300">From simple repairs to complete makeovers, we give your furniture a second life. From simple repairs to complete makeovers, we give your furniture a second life.</p>
                    <a href="#contact" class="w-fit border border-gray-400 px-8 py-4 text-[10px] font-medium uppercase tracking-wide transition hover:border-brand-orange hover:bg-brand-orange">Read More</a>
                </div>
                <div class="relative min-h-[320px] overflow-hidden md:min-h-full">
                    <img src="{{ asset('images/services/service.webp') }}" alt="Custom-designed wooden dining furniture" class="absolute inset-0 h-full w-full object-cover object-[center_57%]">
                    <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/30 to-transparent"></div>
                </div>
            </section>

            <section class="grid gap-8 border-b border-gray-200 py-12 md:grid-cols-[1.25fr_1fr_170px] md:items-center lg:gap-16 lg:py-20">
                <div>
                    <p class="mb-5 text-2xl font-light text-gray-400">03</p>
                    <h2 class="max-w-sm border-b border-brand-dark pb-5 text-xl font-medium tracking-[-0.02em] sm:text-2xl">Space planning and layout</h2>
                </div>
                <p class="max-w-sm text-xs leading-6 text-gray-500">From simple repairs to complete makeovers, we give your furniture a second life. From simple repairs to complete makeovers, we give your furniture a second life.</p>
                <img src="{{ asset('images/services/service.webp') }}" alt="Dining furniture arranged for a comfortable layout" class="h-40 w-full rounded object-cover object-[center_55%] md:h-40 md:w-40 md:justify-self-end">
            </section>

            <section class="grid gap-8 border-b border-gray-200 py-12 md:grid-cols-[1.25fr_1fr_170px] md:items-center lg:gap-16 lg:py-20">
                <div>
                    <p class="mb-5 text-2xl font-light text-gray-400">04</p>
                    <h2 class="max-w-sm border-b border-brand-dark pb-5 text-xl font-medium tracking-[-0.02em] sm:text-2xl">3D design visualization</h2>
                </div>
                <p class="max-w-sm text-xs leading-6 text-gray-500">From simple repairs to complete makeovers, we give your furniture a second life. From simple repairs to complete makeovers, we give your furniture a second life.</p>
                <img src="{{ asset('images/services/service.webp') }}" alt="Furniture concept brought to life in a finished room" class="h-40 w-full rounded object-cover object-[center_55%] md:h-40 md:w-40 md:justify-self-end">
            </section>
        </div>
    </main>

    <section id="contact" class="site-panel site-panel--contact grid min-h-[535px] grid-cols-1 overflow-hidden bg-brand-dark lg:grid-cols-[55%_45%]">
        <div class="relative min-h-[360px] overflow-hidden lg:min-h-[535px]">
            <img src="{{ asset('images/services/contact.webp') }}" alt="Relaxed tropical living space" class="absolute inset-0 h-full w-full object-cover">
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

    @include('partials.site-footer', ['newsletterId' => 'services-newsletter-email'])
</body>
</html>
