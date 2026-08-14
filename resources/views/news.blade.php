<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Read Furniture Hub stories about furniture craftsmanship, materials, interiors, and considered living.">
    <title>News &amp; Journal | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-dark antialiased">
    @php
        $stories = [
            ['image' => 'images/home/category-craft.webp', 'topic' => 'Craftsmanship', 'title' => 'The details that make handcrafted furniture feel different', 'summary' => 'A closer look at carving, joinery, and the patient handwork behind pieces with lasting character.'],
            ['image' => 'images/home/category-materials.webp', 'topic' => 'Materials', 'title' => 'Choosing timber for the way you really live', 'summary' => 'Tone, grain, durability, and care: what to consider before selecting wood for your space.'],
            ['image' => 'images/home/category-trends.webp', 'topic' => 'Outdoor Living', 'title' => 'Creating outdoor rooms that feel naturally connected', 'summary' => 'Simple ways to bring comfort, shade, and an indoor sense of ease to open-air spaces.'],
            ['image' => 'images/home/project-2.webp', 'topic' => 'Design Notes', 'title' => 'How warm lighting changes the feeling of a room', 'summary' => 'Using pools of light, texture, and shadow to make evening interiors more intimate.'],
            ['image' => 'images/about/gallery-4.webp', 'topic' => 'Hospitality', 'title' => 'Furniture made for slow days by the coast', 'summary' => 'Why relaxed proportions and honest materials work beautifully in seaside settings.'],
            ['image' => 'images/services/service.webp', 'topic' => 'Planning', 'title' => 'Before you furnish: five questions to ask about your space', 'summary' => 'A practical starting point for rooms that need to work well before they look complete.'],
        ];
    @endphp

    <section class="site-panel site-panel--section relative min-h-[630px] overflow-hidden bg-brand-dark lg:min-h-[735px]">
        <img src="{{ asset('images/home/quality.webp') }}" alt="Furniture Hub craftspeople working with timber" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(18,18,18,0.88)_0%,rgba(18,18,18,0.58)_48%,rgba(18,18,18,0.24)_100%)]"></div>

        @include('partials.site-header', ['activePage' => 'news'])

        <div class="absolute inset-x-0 bottom-0 mx-auto w-full max-w-[1600px] px-6 pb-16 text-white sm:px-10 sm:pb-20 lg:px-14 lg:pb-24">
            <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.14em] text-white/75 before:block before:h-px before:w-10 before:bg-brand-orange">News &amp; Journal</p>
            <div class="grid items-end gap-9 lg:grid-cols-[1fr_0.55fr]">
                <h1 class="max-w-4xl text-4xl font-medium leading-[1.06] tracking-[-0.045em] sm:text-6xl lg:text-[76px]">Stories of craft,<br><span class="text-white/50">design and living.</span></h1>
                <p class="max-w-md text-sm leading-7 text-white/75 lg:justify-self-end">Ideas, materials, people, and spaces from inside the world of Furniture Hub.</p>
            </div>
        </div>
    </section>

    <main>
        <section id="featured-story" class="bg-[#f1f3f2] py-20 sm:py-28 lg:py-36">
            <div class="mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-14">
                <div class="mb-12 flex items-end justify-between gap-8">
                    <div><p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-brand-orange">Featured Story</p><h2 class="text-3xl font-medium tracking-[-0.035em] sm:text-4xl">Inside the workshop</h2></div>
                    <p class="hidden text-[10px] uppercase tracking-[0.14em] text-gray-400 sm:block">Craftsmanship / 7 min read</p>
                </div>
                <article class="group grid overflow-hidden bg-white lg:grid-cols-[58%_42%]">
                    <div class="min-h-[360px] overflow-hidden sm:min-h-[500px] lg:min-h-[620px]">
                        <img src="{{ asset('images/home/quality.webp') }}" alt="Furniture makers at work in the Furniture Hub workshop" class="h-full w-full object-cover transition duration-1000 ease-out group-hover:scale-[1.025]">
                    </div>
                    <div class="flex items-center p-8 sm:p-12 lg:p-14 xl:p-20">
                        <div>
                            <p class="mb-6 text-[10px] font-semibold uppercase tracking-[0.15em] text-brand-orange">People &amp; Process</p>
                            <h3 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl lg:text-[46px]">Furniture: how we make each piece unique</h3>
                            <p class="mt-7 text-sm leading-7 text-gray-500">From the first timber selection to the final hand finish, every stage leaves a quiet signature. We explore the decisions, skills, and small variations that give crafted furniture its individual character.</p>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="bg-white py-20 sm:py-28 lg:py-36">
            <div class="mx-auto max-w-[1500px] px-6 sm:px-10 lg:px-14">
                <div class="mb-14 grid gap-7 lg:grid-cols-2">
                    <div><p class="mb-5 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.12em] text-gray-500 before:block before:h-px before:w-10 before:bg-gray-400">Latest Stories</p><h2 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl lg:text-[48px]">Ideas for more<br><span class="text-gray-400">considered spaces.</span></h2></div>
                    <p class="max-w-sm self-end text-xs leading-6 text-gray-500 lg:justify-self-end">Explore practical advice, material knowledge, and inspiration from our design and workshop teams.</p>
                </div>

                <div class="grid gap-x-7 gap-y-16 sm:grid-cols-2 lg:grid-cols-3 lg:gap-x-10 lg:gap-y-20">
                    @foreach ($stories as $story)
                        <article class="group">
                            <div class="mb-7 aspect-[4/3] overflow-hidden bg-gray-100">
                                <img src="{{ asset($story['image']) }}" alt="{{ $story['title'] }}" class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.045]" loading="lazy">
                            </div>
                            <p class="mb-4 text-[9px] font-semibold uppercase tracking-[0.15em] text-brand-orange">{{ $story['topic'] }} / Journal</p>
                            <div class="flex items-start justify-between gap-5 border-b border-gray-300 pb-5">
                                <h3 class="text-lg font-semibold leading-6 transition group-hover:text-brand-orange">{{ $story['title'] }}</h3>
                                <span class="shrink-0 text-lg transition duration-300 group-hover:-translate-y-1 group-hover:translate-x-1" aria-hidden="true">&nearr;</span>
                            </div>
                            <p class="pt-5 text-xs leading-6 text-gray-500">{{ $story['summary'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="site-panel site-panel--section grid overflow-hidden bg-brand-dark text-white lg:min-h-[600px] lg:grid-cols-[50%_50%]">
            <div class="relative min-h-[400px] overflow-hidden lg:min-h-[600px]">
                <img src="{{ asset('images/home/category-materials.webp') }}" alt="Furniture Hub timber and material library" class="absolute inset-0 h-full w-full object-cover transition duration-1000 hover:scale-[1.025]">
            </div>
            <div class="flex items-center px-8 py-16 sm:px-14 lg:px-16 xl:px-24">
                <div class="max-w-lg">
                    <p class="mb-6 text-[10px] font-medium uppercase tracking-[0.15em] text-brand-orange">Material Notes</p>
                    <h2 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl lg:text-[48px]">Better choices begin with <span class="text-gray-500">understanding materials.</span></h2>
                    <p class="mt-7 text-sm leading-7 text-gray-400">Visit our showroom to explore timber tones, textures, finishes, fabrics, and the combinations that feel right for your project.</p>
                </div>
            </div>
        </section>

        <section class="bg-[#f1f3f2] py-20 sm:py-28 lg:py-32">
            <div class="mx-auto grid max-w-[1500px] items-center gap-10 px-6 sm:px-10 lg:grid-cols-[1fr_0.8fr] lg:px-14">
                <div>
                    <p class="mb-5 text-[10px] uppercase tracking-[0.14em] text-gray-500">Furniture Hub Journal</p>
                    <h2 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl">Fresh ideas, thoughtful details,<br><span class="text-gray-400">delivered occasionally.</span></h2>
                </div>
                <div class="lg:justify-self-end">
                    <p class="max-w-md text-xs leading-6 text-gray-500">Have a topic you would like our design team to explore, or a project you want to discuss?</p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-block bg-brand-orange px-8 py-4 text-[10px] font-semibold uppercase tracking-wide text-white transition hover:bg-brand-orange-hover">Start a conversation</a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site-footer', ['newsletterId' => 'news-footer-email'])
</body>
</html>
