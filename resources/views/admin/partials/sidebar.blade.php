@php
    $activePage = $activePage ?? '';
    $showDesktop = $showDesktop ?? true;
    $showMobile = $showMobile ?? true;
    $items = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('admin.dashboard'), 'icon' => 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z'],
        ['key' => 'categories', 'label' => 'Categories', 'href' => route('admin.categories.index'), 'icon' => 'M4 5.5A1.5 1.5 0 0 1 5.5 4h5A1.5 1.5 0 0 1 12 5.5v5a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 10.5v-5ZM14 4h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z'],
        ['key' => 'products', 'label' => 'Products', 'href' => route('admin.products.index'), 'icon' => 'm4.5 7.5 7.5-4 7.5 4v9l-7.5 4-7.5-4v-9Zm0 0 7.5 4 7.5-4M12 11.5v9'],
        ['key' => 'feedback', 'label' => 'Reviews & Questions', 'href' => route('admin.feedback.index'), 'icon' => 'M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v9a1.5 1.5 0 0 1-1.5 1.5H10l-5 4v-4.5A1.5 1.5 0 0 1 4 14V5.5Z'],
        ['key' => 'settings', 'label' => 'Settings', 'href' => '#', 'icon' => 'M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm0-12v2m0 13v2m8.5-8.5h-2m-13 0h-2m14.51-6.01-1.42 1.42M7.41 16.59l-1.42 1.42m12.02 0-1.42-1.42M7.41 7.41 5.99 5.99'],
    ];
@endphp

@if ($showDesktop)
<aside class="hidden min-h-screen flex-col bg-brand-dark text-white lg:sticky lg:top-0 lg:flex lg:h-screen">
    <div class="border-b border-white/10 px-8 py-9">
        <a href="{{ route('home') }}" class="flex flex-col leading-none"><span class="text-xl font-bold tracking-[0.15em]">FURNITURE</span><span class="mt-1 text-xs font-semibold tracking-[0.34em] text-gray-500">HUB.</span></a>
        <p class="mt-5 text-[9px] uppercase tracking-[0.2em] text-gray-600">Administration</p>
    </div>
    <nav class="flex-1 px-4 py-8" aria-label="Admin navigation">
        <p class="mb-4 px-4 text-[9px] font-semibold uppercase tracking-[0.2em] text-gray-600">Workspace</p>
        <ul class="space-y-2">
            @foreach ($items as $item)
                <li><a href="{{ $item['href'] }}" @class(['group flex items-center gap-4 rounded px-4 py-3.5 text-xs font-medium transition', 'bg-brand-orange text-white shadow-lg shadow-black/10' => $activePage === $item['key'], 'text-gray-400 hover:bg-white/5 hover:text-white' => $activePage !== $item['key']])><svg class="h-[18px] w-[18px] shrink-0 fill-none stroke-current" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg><span>{{ $item['label'] }}</span>@if ($activePage !== $item['key'])<span class="ml-auto text-gray-700">›</span>@endif</a></li>
            @endforeach
        </ul>
    </nav>
    <div class="border-t border-white/10 p-4">
        <div class="mb-3 flex items-center gap-3 px-4 py-3"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-xs font-semibold uppercase text-brand-orange">{{ substr((string) session('admin_username'), 0, 1) }}</span><div><p class="text-xs font-medium">{{ session('admin_username') }}</p><p class="mt-1 text-[9px] uppercase tracking-[0.14em] text-gray-600">Administrator</p></div></div>
        <form action="{{ route('admin.logout') }}" method="post">@csrf<button class="w-full rounded px-4 py-3 text-left text-xs text-gray-500 transition hover:bg-white/5 hover:text-white">Log out</button></form>
    </div>
</aside>
@endif

@if ($showMobile)
<details class="group relative lg:hidden">
    <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded border border-gray-200 bg-white [&::-webkit-details-marker]:hidden" aria-label="Toggle admin navigation"><svg class="h-5 w-5 group-open:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg><span class="hidden text-xl group-open:block">×</span></summary>
    <nav class="absolute left-0 top-full z-50 mt-3 w-72 rounded bg-brand-dark p-4 text-white shadow-2xl">
        <p class="mb-4 border-b border-white/10 px-3 pb-4 text-sm font-bold tracking-[0.15em]">FURNITURE <span class="text-gray-500">HUB.</span></p>
        @foreach ($items as $item)<a href="{{ $item['href'] }}" @class(['mb-1 flex items-center gap-3 rounded px-3 py-3 text-xs', 'bg-brand-orange text-white' => $activePage === $item['key'], 'text-gray-400' => $activePage !== $item['key']])>{{ $item['label'] }}</a>@endforeach
        <form action="{{ route('admin.logout') }}" method="post" class="mt-3 border-t border-white/10 pt-3">@csrf<button class="w-full px-3 py-3 text-left text-xs text-gray-500">Log out</button></form>
    </nav>
</details>
@endif
