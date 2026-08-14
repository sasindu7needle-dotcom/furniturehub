<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Dashboard | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f1f3f2] font-sans text-brand-dark antialiased">
    @php
        $adminNavigation = [
            [
                'label' => 'Dashboard',
                'href' => route('admin.dashboard'),
                'active' => true,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75h6.5v6.5h-6.5v-6.5Zm10 0h6.5v6.5h-6.5v-6.5Zm-10 10h6.5v6.5h-6.5v-6.5Zm10 0h6.5v6.5h-6.5v-6.5Z"/>',
            ],
            [
                'label' => 'Categories',
                'href' => route('admin.categories.index'),
                'active' => false,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 5.75A1.75 1.75 0 0 1 5.75 4h4.5A1.75 1.75 0 0 1 12 5.75v4.5A1.75 1.75 0 0 1 10.25 12h-4.5A1.75 1.75 0 0 1 4 10.25v-4.5Zm8 8A1.75 1.75 0 0 1 13.75 12h4.5A1.75 1.75 0 0 1 20 13.75v4.5A1.75 1.75 0 0 1 18.25 20h-4.5A1.75 1.75 0 0 1 12 18.25v-4.5ZM15 4h5v5h-5V4ZM4 15h5v5H4v-5Z"/>',
            ],
            [
                'label' => 'Products',
                'href' => route('admin.products.index'),
                'active' => false,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m4.5 7.5 7.5-4 7.5 4v9l-7.5 4-7.5-4v-9Zm0 0 7.5 4 7.5-4M12 11.5v9"/>',
            ],
            [
                'label' => 'Reviews & Questions',
                'href' => route('admin.feedback.index'),
                'active' => false,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v9a1.5 1.5 0 0 1-1.5 1.5H10l-5 4v-4.5A1.5 1.5 0 0 1 4 14V5.5Z"/>',
            ],
            [
                'label' => 'Settings',
                'href' => '#settings',
                'active' => false,
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 15.25A3.25 3.25 0 1 0 12 8.75a3.25 3.25 0 0 0 0 6.5Zm7.14-1.12.04-.04a2 2 0 0 0 0-2.82l-.04-.04a2 2 0 0 1-.42-2.18l.02-.05a2 2 0 0 0-1.41-2.45l-.06-.01a2 2 0 0 1-1.55-1.6v-.06a2 2 0 0 0-2-1.88h-.06a2 2 0 0 1-1.97-1.07l-.02-.05a2 2 0 0 0-2.74-.73l-.05.03a2 2 0 0 1-2.22 0l-.05-.03a2 2 0 0 0-2.74.73l-.02.05A2 2 0 0 1 1.9 4h-.06a2 2 0 0 0-2 1.88v.06A2 2 0 0 1-1.7 7.54l-.06.01A2 2 0 0 0-3.17 10l.02.05a2 2 0 0 1-.42 2.18l-.04.04a2 2 0 0 0 0 2.82l.04.04a2 2 0 0 1 .42 2.18l-.02.05a2 2 0 0 0 1.41 2.45l.06.01a2 2 0 0 1 1.55 1.6v.06a2 2 0 0 0 2 1.88h.06a2 2 0 0 1 1.97 1.07l.02.05a2 2 0 0 0 2.74.73l.05-.03a2 2 0 0 1 2.22 0l.05.03a2 2 0 0 0 2.74-.73l.02-.05a2 2 0 0 1 1.97-1.07h.06a2 2 0 0 0 2-1.88v-.06a2 2 0 0 1 1.55-1.6l.06-.01a2 2 0 0 0 1.41-2.45l-.02-.05a2 2 0 0 1 .42-2.18Z" transform="translate(4 -1) scale(.8)"/>',
            ],
        ];
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        <aside class="hidden min-h-screen flex-col bg-brand-dark text-white lg:sticky lg:top-0 lg:flex lg:h-screen">
            <div class="border-b border-white/10 px-8 py-9">
                <a href="{{ route('home') }}" class="flex flex-col leading-none" aria-label="Furniture Hub website">
                    <span class="text-xl font-bold tracking-[0.15em]">FURNITURE</span>
                    <span class="mt-1 text-xs font-semibold tracking-[0.34em] text-gray-500">HUB.</span>
                </a>
                <p class="mt-5 text-[9px] uppercase tracking-[0.2em] text-gray-600">Administration</p>
            </div>

            <nav class="flex-1 px-4 py-8" aria-label="Admin navigation">
                <p class="mb-4 px-4 text-[9px] font-semibold uppercase tracking-[0.2em] text-gray-600">Workspace</p>
                <ul class="space-y-2">
                    @foreach ($adminNavigation as $item)
                        <li>
                            <a href="{{ $item['href'] }}" @class([
                                'group flex items-center gap-4 rounded px-4 py-3.5 text-xs font-medium transition',
                                'bg-brand-orange text-white shadow-lg shadow-black/10' => $item['active'],
                                'text-gray-400 hover:bg-white/5 hover:text-white' => ! $item['active'],
                            ])>
                                <svg class="h-[18px] w-[18px] shrink-0 fill-none stroke-current" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">{!! $item['icon'] !!}</svg>
                                <span>{{ $item['label'] }}</span>
                                @if (! $item['active'])
                                    <svg class="ml-auto h-3 w-3 text-gray-600 transition group-hover:translate-x-0.5 group-hover:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="mb-3 flex items-center gap-3 px-4 py-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-xs font-semibold uppercase text-brand-orange">{{ substr((string) session('admin_username'), 0, 1) }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium">{{ session('admin_username') }}</p>
                        <p class="mt-1 text-[9px] uppercase tracking-[0.14em] text-gray-600">Administrator</p>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="post">
                    @csrf
                    <button class="flex w-full items-center gap-4 rounded px-4 py-3 text-xs font-medium text-gray-500 transition hover:bg-white/5 hover:text-white">
                        <svg class="h-[18px] w-[18px] fill-none stroke-current" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.25 8.75V5.5A1.5 1.5 0 0 0 12.75 4h-7.5a1.5 1.5 0 0 0-1.5 1.5v13a1.5 1.5 0 0 0 1.5 1.5h7.5a1.5 1.5 0 0 0 1.5-1.5v-3.25M10 12h10m-3.5-3.5L20 12l-3.5 3.5"/></svg>
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-gray-200 bg-white/95 px-5 backdrop-blur sm:px-8 lg:h-24 lg:px-10 xl:px-14">
                <div class="flex items-center gap-4">
                    <details class="group relative lg:hidden">
                        <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded border border-gray-200 bg-white text-brand-dark [&::-webkit-details-marker]:hidden" aria-label="Toggle admin navigation">
                            <svg class="h-5 w-5 group-open:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            <svg class="hidden h-5 w-5 group-open:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m6 18 12-12M6 6l12 12"/></svg>
                        </summary>
                        <nav class="absolute left-0 top-full mt-3 w-72 rounded bg-brand-dark p-4 text-white shadow-2xl" aria-label="Mobile admin navigation">
                            <a href="{{ route('home') }}" class="mb-5 block border-b border-white/10 px-3 pb-5 leading-none">
                                <span class="block text-sm font-bold tracking-[0.15em]">FURNITURE</span>
                                <span class="mt-1 block text-[9px] tracking-[0.34em] text-gray-500">HUB.</span>
                            </a>
                            <ul class="space-y-1">
                                @foreach ($adminNavigation as $item)
                                    <li><a href="{{ $item['href'] }}" @class(['flex items-center gap-3 rounded px-3 py-3 text-xs transition', 'bg-brand-orange text-white' => $item['active'], 'text-gray-400 hover:bg-white/5 hover:text-white' => ! $item['active']])><svg class="h-4 w-4 fill-none stroke-current" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">{!! $item['icon'] !!}</svg>{{ $item['label'] }}</a></li>
                                @endforeach
                            </ul>
                            <form action="{{ route('admin.logout') }}" method="post" class="mt-4 border-t border-white/10 pt-4">
                                @csrf
                                <button class="w-full px-3 py-3 text-left text-xs text-gray-500 transition hover:text-white">Log out</button>
                            </form>
                        </nav>
                    </details>
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-gray-400">Admin workspace</p>
                        <h1 class="mt-1 text-lg font-semibold tracking-[-0.02em] sm:text-xl">Dashboard</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="hidden items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500 transition hover:text-brand-orange sm:flex">View website <span aria-hidden="true">↗</span></a>
                    <span class="hidden h-7 w-px bg-gray-200 sm:block"></span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-dark text-xs font-semibold uppercase text-brand-orange">{{ substr((string) session('admin_username'), 0, 1) }}</div>
                </div>
            </header>

            <main class="px-5 py-8 sm:px-8 sm:py-10 lg:px-10 lg:py-12 xl:px-14">
                <section class="relative mb-8 overflow-hidden rounded bg-brand-dark px-6 py-9 text-white sm:px-9 sm:py-11 lg:px-12">
                    <img src="{{ asset('images/home/hero.webp') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-[center_60%] opacity-20" aria-hidden="true">
                    <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/95 to-brand-dark/60"></div>
                    <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="mb-4 flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.16em] text-gray-400 before:block before:h-px before:w-8 before:bg-brand-orange">Overview</p>
                            <h2 class="text-3xl font-medium leading-tight tracking-[-0.035em] sm:text-4xl">Welcome back, <span class="text-gray-500">{{ session('admin_username') }}.</span></h2>
                            <p class="mt-4 max-w-2xl text-xs leading-6 text-gray-400 sm:text-sm">Manage your furniture catalogue, organize categories, and maintain your store configuration from one place.</p>
                        </div>
                        <p class="shrink-0 text-[10px] uppercase tracking-[0.14em] text-gray-500">{{ now()->format('l, d F Y') }}</p>
                    </div>
                </section>

                <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Store overview">
                    @foreach ([
                        ['label' => 'Total Products', 'value' => str_pad((string) $productCount, 2, '0', STR_PAD_LEFT), 'note' => 'Catalogue items', 'accent' => true],
                        ['label' => 'Categories', 'value' => str_pad((string) $categoryCount, 2, '0', STR_PAD_LEFT), 'note' => 'Catalogue groups', 'accent' => false],
                        ['label' => 'Featured Items', 'value' => str_pad((string) $featuredCount, 2, '0', STR_PAD_LEFT), 'note' => 'Priority products', 'accent' => false],
                        ['label' => 'Pending Feedback', 'value' => str_pad((string) $pendingFeedbackCount, 2, '0', STR_PAD_LEFT), 'note' => 'Needs moderation', 'accent' => false],
                    ] as $stat)
                        <article class="rounded border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-orange/40 hover:shadow-lg">
                            <div class="mb-8 flex items-center justify-between">
                                <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-gray-400">{{ $stat['label'] }}</p>
                                <span class="h-2 w-2 rounded-full {{ $stat['accent'] ? 'bg-brand-orange' : 'bg-gray-300' }}"></span>
                            </div>
                            <p class="text-3xl font-semibold tracking-[-0.04em]">{{ $stat['value'] }}</p>
                            <p class="mt-2 text-[10px] text-gray-400">{{ $stat['note'] }}</p>
                        </article>
                    @endforeach
                </section>

                <section class="grid gap-6 xl:grid-cols-[1.45fr_0.75fr]">
                    <div class="rounded border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-8 flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="mb-3 text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Management</p>
                                <h2 class="text-2xl font-medium tracking-[-0.03em]">Store administration</h2>
                            </div>
                            <p class="text-xs text-gray-400">Choose a section to manage</p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                            @foreach ([
                                ['id' => 'categories', 'href' => route('admin.categories.index'), 'number' => '01', 'title' => 'Categories', 'description' => 'Organize products into clear furniture collections.'],
                                ['id' => 'products', 'href' => route('admin.products.index'), 'number' => '02', 'title' => 'Products', 'description' => 'Maintain product details, pricing, imagery, and availability.'],
                                ['id' => 'feedback', 'href' => route('admin.feedback.index'), 'number' => '03', 'title' => 'Feedback', 'description' => 'Approve reviews and answer customer product questions.'],
                                ['id' => 'settings', 'href' => '#settings', 'number' => '04', 'title' => 'Settings', 'description' => 'Control the store profile and administrative preferences.'],
                            ] as $section)
                                <a id="{{ $section['id'] }}" href="{{ $section['href'] }}" class="group scroll-mt-28 rounded border border-gray-200 p-5 transition duration-300 hover:border-brand-orange hover:bg-brand-dark hover:text-white sm:p-6">
                                    <p class="mb-10 text-lg font-light text-gray-300 transition group-hover:text-brand-orange">{{ $section['number'] }}</p>
                                    <div class="flex items-end justify-between gap-4">
                                        <div>
                                            <h3 class="mb-3 text-base font-semibold">{{ $section['title'] }}</h3>
                                            <p class="text-[11px] leading-5 text-gray-400">{{ $section['description'] }}</p>
                                        </div>
                                        <span class="mb-1 text-gray-300 transition group-hover:translate-x-1 group-hover:text-brand-orange" aria-hidden="true">→</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <aside class="rounded bg-brand-orange p-7 text-white shadow-sm sm:p-8">
                        <div class="flex h-full min-h-64 flex-col justify-between">
                            <div>
                                <p class="mb-5 text-[9px] font-semibold uppercase tracking-[0.16em] text-white/70">Quick access</p>
                                <h2 class="text-2xl font-medium leading-tight tracking-[-0.03em]">Keep your catalogue<br>fresh and considered.</h2>
                                <p class="mt-5 text-xs leading-6 text-white/70">Review products and categories regularly to keep the storefront accurate.</p>
                            </div>
                    <a href="{{ route('shop') }}" target="_blank" rel="noopener noreferrer" class="mt-8 flex items-center justify-between border-t border-white/30 pt-5 text-[10px] font-semibold uppercase tracking-[0.12em]">Open storefront <span aria-hidden="true">↗</span></a>
                        </div>
                    </aside>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
