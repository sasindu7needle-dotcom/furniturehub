<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore Furniture Hub interior, furniture, hospitality, and outdoor design projects across Sri Lanka.">
    <title>Projects | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $projects = [
            ['image' => 'images/home/project-1.webp', 'category' => 'Hospitality', 'title' => 'The Courtyard Retreat', 'location' => 'Galle', 'size' => 'md:col-span-2', 'aspect' => 'aspect-[4/5] md:aspect-[16/9]'],
            ['image' => 'images/home/project-2.webp', 'category' => 'Residential', 'title' => 'Amber House', 'location' => 'Colombo 07', 'size' => 'md:col-span-1', 'aspect' => 'aspect-[4/5]'],
            ['image' => 'images/about/gallery-1.webp', 'category' => 'Hospitality', 'title' => 'Garden Table', 'location' => 'Kandy', 'size' => 'md:col-span-1', 'aspect' => 'aspect-[4/5]'],
            ['image' => 'images/home/project-3.webp', 'category' => 'Custom Furniture', 'title' => 'Colour & Curve', 'location' => 'Mount Lavinia', 'size' => 'md:col-span-2', 'aspect' => 'aspect-[4/5] md:aspect-[16/9]'],
            ['image' => 'images/about/gallery-2.webp', 'category' => 'Commercial', 'title' => 'The Green Room', 'location' => 'Colombo 03', 'size' => 'md:col-span-1', 'aspect' => 'aspect-[4/5]'],
            ['image' => 'images/about/gallery-4.webp', 'category' => 'Outdoor', 'title' => 'Coastal Ease', 'location' => 'Hikkaduwa', 'size' => 'md:col-span-1', 'aspect' => 'aspect-[4/5]'],
        ];

        $steps = [
            ['number' => '01', 'title' => 'Discover', 'text' => 'We begin by understanding your space, routines, and the atmosphere you want to create.'],
            ['number' => '02', 'title' => 'Define', 'text' => 'Ideas become a clear direction through material studies, layouts, and considered selections.'],
            ['number' => '03', 'title' => 'Create', 'text' => 'Our craftspeople bring each detail to life with careful construction and finishing.'],
            ['number' => '04', 'title' => 'Complete', 'text' => 'We deliver, install, and style every element until the space feels entirely resolved.'],
        ];
    @endphp

    <section class="site-panel site-panel--section relative min-h-[660px] overflow-hidden bg-brand-dark lg:min-h-[780px]">
        <img src="{{ asset('images/home/project-1.webp') }}" alt="Furniture Hub courtyard project" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(18,18,18,0.82)_0%,rgba(18,18,18,0.42)_52%,rgba(18,18,18,0.2)_100%)]"></div>

        @include('partials.site-header', ['activePage' => 'projects'])

        <div class="absolute inset-x-0 bottom-0 mx-auto flex w-full max-w-[1600px] flex-col justify-end px-6 pb-16 text-white sm:px-10 sm:pb-20 lg:px-14 lg:pb-24">
            <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.14em] text-white/80 before:block before:h-px before:w-10 before:bg-brand-orange">Selected Projects</p>
            <div class="grid items-end gap-9 lg:grid-cols-[1fr_0.55fr]">
                <h1 class="max-w-4xl text-4xl font-medium leading-[1.06] tracking-[-0.045em] sm:text-6xl lg:text-[76px]">Spaces shaped by<br><span class="text-white/50">purpose and feeling.</span></h1>
                <p class="max-w-md text-sm leading-7 text-white/75 lg:justify-self-end">A collection of residential, hospitality, and commercial spaces united by thoughtful materials and enduring comfort.</p>
            </div>
        </div>
    </section>

    <main>
        <section class="bg-[#f1f3f2] py-20 sm:py-28 lg:py-36">
            <div class="mx-auto grid max-w-[1500px] gap-12 px-6 sm:px-10 lg:grid-cols-[0.72fr_1.28fr] lg:gap-20 lg:px-14">
                <div>
                    <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-brand-orange">Our Work</p>
                    <p class="text-xs uppercase tracking-[0.12em] text-gray-400">Furniture / Interiors / Styling</p>
                </div>
                <div>
                    <h2 class="max-w-4xl text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl lg:text-[50px]">Every project begins with listening and ends with a space that feels <span class="text-gray-400">natural, personal, and complete.</span></h2>
                    <div class="mt-12 grid grid-cols-3 border-t border-gray-300 pt-7">
                        <div><p class="text-lg font-medium sm:text-xl">Residential</p><p class="mt-2 text-[10px] uppercase tracking-wide text-gray-500">Personal spaces</p></div>
                        <div><p class="text-lg font-medium sm:text-xl">Hospitality</p><p class="mt-2 text-[10px] uppercase tracking-wide text-gray-500">Welcoming places</p></div>
                        <div><p class="text-lg font-medium sm:text-xl">Commercial</p><p class="mt-2 text-[10px] uppercase tracking-wide text-gray-500">Working environments</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-28 lg:py-36">
            <div class="mx-auto max-w-[1600px] px-4 sm:px-8 lg:px-12">
                <div class="mb-12 flex flex-col gap-7 px-2 sm:mb-16 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Project Collection</p>
                        <h2 class="text-3xl font-medium tracking-[-0.035em] sm:text-4xl lg:text-[48px]">Designed for real life.<br><span class="text-gray-400">Made to last.</span></h2>
                    </div>
                    <p class="max-w-sm text-xs leading-6 text-gray-500">From quiet homes to lively hospitality spaces, each project responds to its setting and the people who use it.</p>
                </div>

                <div class="grid gap-2 md:grid-cols-3">
                    @foreach ($projects as $project)
                        <article class="group {{ $project['size'] }}">
                            <a href="{{ route('contact') }}" class="relative block overflow-hidden bg-gray-100 {{ $project['aspect'] }}" aria-label="Enquire about {{ $project['title'] }}">
                                <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }} project" class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.04]" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/5 to-transparent transition duration-500 group-hover:from-black/85"></div>
                                <div class="absolute inset-x-0 bottom-0 flex translate-y-1 items-end justify-between gap-6 p-6 text-white transition duration-500 group-hover:translate-y-0 sm:p-8">
                                    <div>
                                        <p class="mb-2 text-[9px] uppercase tracking-[0.16em] text-white/65">{{ $project['category'] }} / {{ $project['location'] }}</p>
                                        <h3 class="text-xl font-medium tracking-[-0.02em] sm:text-2xl">{{ $project['title'] }}</h3>
                                    </div>
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/50 text-lg transition duration-300 group-hover:border-brand-orange group-hover:bg-brand-orange" aria-hidden="true">&nearr;</span>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="site-panel site-panel--section grid overflow-hidden bg-brand-dark text-white lg:min-h-[680px] lg:grid-cols-[58%_42%]">
            <div class="relative min-h-[500px] overflow-hidden lg:min-h-[680px]">
                <img src="{{ asset('images/home/project-3.webp') }}" alt="Colour and Curve featured furniture project" class="absolute inset-0 h-full w-full object-cover object-center transition duration-1000 hover:scale-[1.025]">
            </div>
            <div class="flex items-center px-8 py-16 sm:px-14 lg:px-16 xl:px-20">
                <div class="max-w-lg">
                    <p class="mb-7 text-[10px] font-medium uppercase tracking-[0.16em] text-brand-orange">Featured / Custom Furniture</p>
                    <h2 class="text-4xl font-medium leading-tight tracking-[-0.04em] sm:text-5xl">Colour & Curve</h2>
                    <p class="mt-3 text-xs uppercase tracking-[0.12em] text-gray-500">Mount Lavinia / 2026</p>
                    <p class="mt-9 text-sm leading-7 text-gray-400">A playful study in proportion, natural rattan, and saturated colour. The project balances a bold architectural setting with a chair designed for everyday ease.</p>
                    <dl class="mt-10 grid grid-cols-2 gap-x-8 gap-y-6 border-t border-gray-700 pt-8 text-xs">
                        <div><dt class="mb-2 text-[9px] uppercase tracking-wide text-gray-500">Scope</dt><dd>Furniture design</dd></div>
                        <div><dt class="mb-2 text-[9px] uppercase tracking-wide text-gray-500">Material</dt><dd>Rattan & timber</dd></div>
                        <div><dt class="mb-2 text-[9px] uppercase tracking-wide text-gray-500">Setting</dt><dd>Residential</dd></div>
                        <div><dt class="mb-2 text-[9px] uppercase tracking-wide text-gray-500">Year</dt><dd>2026</dd></div>
                    </dl>
                    <a href="{{ route('contact') }}" class="mt-10 inline-flex items-center gap-3 bg-brand-orange px-8 py-4 text-[10px] font-semibold uppercase tracking-wide transition hover:bg-brand-orange-hover">Start a project <span aria-hidden="true">&rarr;</span></a>
                </div>
            </div>
        </section>

        <section class="bg-[#f1f3f2] py-20 sm:py-28 lg:py-36">
            <div class="mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-14">
                <div class="mb-14 grid gap-8 lg:grid-cols-2">
                    <div><p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-brand-orange">How We Work</p><h2 class="text-3xl font-medium tracking-[-0.035em] sm:text-4xl lg:text-[48px]">From first idea<br>to <span class="text-gray-400">final detail.</span></h2></div>
                    <p class="max-w-md self-end text-xs leading-6 text-gray-500 lg:justify-self-end">A clear, collaborative process keeps every decision connected to the original vision.</p>
                </div>
                <div class="grid border-y border-gray-300 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($steps as $step)
                        <article class="border-b border-gray-300 px-5 py-9 last:border-b-0 sm:border-r sm:[&:nth-child(2)]:border-r-0 lg:border-b-0 lg:[&:nth-child(2)]:border-r lg:last:border-r-0">
                            <p class="mb-12 text-[10px] text-brand-orange">{{ $step['number'] }}</p>
                            <h3 class="mb-4 text-lg font-semibold">{{ $step['title'] }}</h3>
                            <p class="text-xs leading-6 text-gray-500">{{ $step['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <section class="site-panel site-panel--contact grid min-h-[520px] overflow-hidden bg-brand-dark text-white lg:grid-cols-[54%_46%]">
        <div class="relative min-h-[350px] overflow-hidden lg:min-h-[520px]">
            <img src="{{ asset('images/services/contact.webp') }}" alt="Furniture Hub interior consultation" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent to-brand-dark/65"></div>
        </div>
        <div class="flex items-center px-8 py-16 sm:px-14 lg:px-16 xl:px-24">
            <div>
                <p class="mb-5 text-[10px] uppercase tracking-[0.14em] text-gray-400">Have a space in mind?</p>
                <h2 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl">Let's make something<br><span class="text-gray-500">remarkable together.</span></h2>
                <a href="{{ route('contact') }}" class="mt-8 inline-block bg-brand-orange px-8 py-4 text-[10px] font-semibold uppercase tracking-wide transition hover:bg-brand-orange-hover">Discuss your project</a>
            </div>
        </div>
    </section>

    @include('partials.site-footer', ['newsletterId' => 'projects-newsletter-email'])
</body>
</html>
