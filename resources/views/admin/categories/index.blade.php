<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="robots" content="noindex, nofollow"><title>Categories | Furniture Hub Admin</title>@include('partials.favicon')@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="min-h-screen bg-[#f1f3f2] font-sans text-brand-dark antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        @include('admin.partials.sidebar', ['activePage' => 'categories', 'showMobile' => false])
        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-gray-200 bg-white/95 px-5 backdrop-blur sm:px-8 lg:h-24 lg:px-10 xl:px-14">
                <div class="flex items-center gap-4"><div class="lg:hidden">@include('admin.partials.sidebar', ['activePage' => 'categories', 'showDesktop' => false])</div><div><p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-gray-400">Catalogue management</p><h1 class="mt-1 text-lg font-semibold sm:text-xl">Categories</h1></div></div>
                <a href="{{ route('shop') }}" target="_blank" rel="noopener noreferrer" class="text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500 hover:text-brand-orange">View shop ↗</a>
            </header>
            <main class="px-5 py-8 sm:px-8 lg:px-10 lg:py-12 xl:px-14">
                @if (session('status'))<div class="mb-6 border-l-2 border-emerald-500 bg-emerald-50 px-5 py-4 text-xs text-emerald-700" role="status">{{ session('status') }}</div>@endif
                @if ($errors->has('category'))<div class="mb-6 border-l-2 border-red-500 bg-red-50 px-5 py-4 text-xs text-red-700" role="alert">{{ $errors->first('category') }}</div>@endif
                <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><p class="mb-3 flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.16em] text-gray-400 before:h-px before:w-8 before:bg-brand-orange">Product taxonomy</p><h2 class="text-3xl font-medium tracking-[-0.035em]">Manage <span class="text-gray-400">categories</span></h2><p class="mt-3 max-w-xl text-xs leading-6 text-gray-500">Active categories are immediately available in the frontend Shop filter.</p></div><span class="text-[10px] uppercase tracking-[0.14em] text-gray-400">{{ $categories->count() }} total</span></div>

                <div class="grid gap-7 xl:grid-cols-[390px_minmax(0,1fr)]">
                    <section class="h-fit rounded bg-brand-dark p-6 text-white sm:p-8">
                        <p class="mb-3 text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Create new</p><h3 class="mb-7 text-2xl font-medium">Add a category</h3>
                        <form action="{{ route('admin.categories.store') }}" method="post" class="space-y-5">@csrf
                            <div><label for="name" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-400">Name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="100" class="h-12 w-full border border-white/15 bg-white/5 px-4 text-sm text-white outline-none focus:border-brand-orange" placeholder="e.g. Bedroom"></div>
                            <div><label for="description" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-400">Description</label><textarea id="description" name="description" rows="4" maxlength="500" class="w-full resize-y border border-white/15 bg-white/5 px-4 py-3 text-sm leading-6 text-white outline-none focus:border-brand-orange" placeholder="Brief category description">{{ old('description') }}</textarea></div>
                            <div><label for="sort_order" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-400">Display order</label><input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $categories->max('sort_order') + 1) }}" required class="h-12 w-full border border-white/15 bg-white/5 px-4 text-sm text-white outline-none focus:border-brand-orange"></div>
                            <label class="flex cursor-pointer items-center gap-3 text-xs text-gray-300"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', true)) class="h-4 w-4 accent-[#c17d4b]"> Show on frontend shop</label>
                            @if ($errors->any())<div class="border-l-2 border-red-500 bg-red-500/10 px-4 py-3 text-xs leading-5 text-red-200">{{ $errors->first() }}</div>@endif
                            <button class="h-12 w-full bg-brand-orange text-[10px] font-semibold uppercase tracking-[0.12em] transition hover:bg-brand-orange-hover">Create category</button>
                        </form>
                    </section>

                    <section class="min-w-0 rounded border border-gray-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-gray-200 px-5 py-5 sm:px-7"><div><p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Current structure</p><h3 class="mt-2 text-xl font-medium">All categories</h3></div></div>
                        @forelse ($categories as $category)
                            <article class="grid gap-5 border-b border-gray-200 px-5 py-6 last:border-b-0 sm:px-7 md:grid-cols-[minmax(0,1fr)_110px_auto] md:items-center">
                                <div class="min-w-0"><div class="mb-2 flex flex-wrap items-center gap-3"><h4 class="font-semibold">{{ $category->name }}</h4><span class="rounded-full px-2.5 py-1 text-[9px] font-semibold uppercase {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $category->is_active ? 'Active' : 'Hidden' }}</span></div><p class="text-[10px] text-gray-400">/{{ $category->slug }}</p><p class="mt-3 max-w-xl text-xs leading-5 text-gray-500">{{ $category->description ?: 'No description provided.' }}</p></div>
                                <div><p class="text-[9px] uppercase tracking-[0.12em] text-gray-400">Order</p><p class="mt-2 text-lg font-semibold">{{ str_pad((string) $category->sort_order, 2, '0', STR_PAD_LEFT) }}</p></div>
                                <div class="flex gap-2 md:justify-end"><a href="{{ route('admin.categories.edit', $category) }}" class="border border-gray-300 px-4 py-2.5 text-[9px] font-semibold uppercase tracking-wide hover:border-brand-orange hover:text-brand-orange">Edit</a><form action="{{ route('admin.categories.destroy', $category) }}" method="post" data-confirm="Delete {{ $category->name }}? This will remove it from the frontend Shop filter.">@csrf @method('DELETE')<button class="border border-red-200 px-4 py-2.5 text-[9px] font-semibold uppercase tracking-wide text-red-600 hover:bg-red-600 hover:text-white">Delete</button></form></div>
                            </article>
                        @empty
                            <div class="px-7 py-16 text-center"><p class="font-medium">No categories yet.</p><p class="mt-2 text-xs text-gray-500">Use the form to create the first category.</p></div>
                        @endforelse
                    </section>
                </div>
            </main>
        </div>
    </div>
</body></html>
