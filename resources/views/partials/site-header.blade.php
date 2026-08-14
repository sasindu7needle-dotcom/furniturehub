@php
    $activePage = $activePage ?? '';
    $navigation = [
        ['key' => 'home', 'label' => 'HOME', 'href' => route('home')],
        ['key' => 'about', 'label' => 'ABOUT US', 'href' => route('about')],
        ['key' => 'shop', 'label' => 'SHOP', 'href' => route('shop')],
        ['key' => 'services', 'label' => 'SERVICES', 'href' => route('services')],
        ['key' => 'projects', 'label' => 'PROJECTS', 'href' => route('projects')],
        ['key' => 'news', 'label' => 'NEWS', 'href' => route('news')],
    ];
@endphp

<header class="relative z-50 mx-4 mt-4 sm:mx-6 lg:mx-8">
    <div class="flex h-14 items-center justify-between overflow-visible rounded-lg bg-white shadow-lg">
        <a href="{{ route('home') }}" class="flex h-full shrink-0 items-center rounded-l-lg bg-brand-dark px-5" aria-label="Furniture Hub home">
            <span class="flex flex-col leading-none">
                <span class="text-sm font-bold tracking-widest text-white">FURNITURE</span>
                <span class="text-[8px] uppercase tracking-[0.2em] text-gray-400">H U B .</span>
            </span>
        </a>

        <nav class="hidden items-center gap-7 px-5 lg:flex" aria-label="Primary navigation">
            @foreach ($navigation as $item)
                <a href="{{ $item['href'] }}" @class([
                    'flex items-center text-[11px] font-semibold tracking-wide transition',
                    'text-brand-dark' => $activePage === $item['key'],
                    'text-gray-600 hover:text-brand-dark' => $activePage !== $item['key'],
                ])>
                    {{ $item['label'] }}
                    @if ($item['dropdown'] ?? false)
                        <svg class="ml-1 h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="ml-auto hidden h-full items-center lg:flex">
            <div class="flex items-center gap-4 px-5 text-gray-600">
                <button type="button" class="transition hover:text-brand-orange" aria-label="Wishlist">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </button>
                <button type="button" class="transition hover:text-brand-orange" aria-label="Shopping cart">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </button>
                <button type="button" class="transition hover:text-brand-orange" aria-label="Account">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </button>
            </div>
            <a href="{{ $contactHref ?? route('contact') }}" class="flex h-full items-center gap-1.5 rounded-r-lg bg-brand-orange px-6 text-[11px] font-semibold tracking-wide text-white transition hover:bg-brand-orange-hover">
                <span>CONTACT</span>
                <svg class="h-2.5 w-2.5 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            </a>
        </div>

        <details class="group relative ml-auto lg:hidden">
            <summary class="flex h-14 w-14 cursor-pointer list-none items-center justify-center text-brand-dark [&::-webkit-details-marker]:hidden" aria-label="Toggle navigation">
                <svg class="h-5 w-5 group-open:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg class="hidden h-5 w-5 group-open:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </summary>
            <nav class="absolute right-0 top-full mt-2 w-64 rounded-lg bg-white p-4 shadow-xl" aria-label="Mobile navigation">
                @foreach ($navigation as $item)
                    <a href="{{ $item['href'] }}" @class([
                        'block border-b border-gray-100 px-2 py-3 text-xs font-semibold transition last:border-0',
                        'text-brand-orange' => $activePage === $item['key'],
                        'text-gray-600 hover:text-brand-orange' => $activePage !== $item['key'],
                    ])>{{ $item['label'] }}</a>
                @endforeach
                <a href="{{ $contactHref ?? route('contact') }}" class="mt-3 block rounded bg-brand-orange px-4 py-3 text-center text-xs font-semibold text-white">CONTACT</a>
            </nav>
        </details>
    </div>
</header>
