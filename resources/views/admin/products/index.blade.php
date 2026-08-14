<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Products | Furniture Hub Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f1f3f2] font-sans text-brand-dark antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        @include('admin.partials.sidebar', ['activePage' => 'products', 'showMobile' => false])

        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-gray-200 bg-white/95 px-5 backdrop-blur sm:px-8 lg:h-24 lg:px-10 xl:px-14">
                <div class="flex items-center gap-4">
                    <div class="lg:hidden">@include('admin.partials.sidebar', ['activePage' => 'products', 'showDesktop' => false])</div>
                    <div><p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-gray-400">Catalogue management</p><h1 class="mt-1 text-lg font-semibold sm:text-xl">Products</h1></div>
                </div>
                <a href="{{ route('shop') }}" target="_blank" rel="noopener noreferrer" class="text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500 hover:text-brand-orange">View shop &nearr;</a>
            </header>

            <main class="px-5 py-8 sm:px-8 lg:px-10 lg:py-12 xl:px-14">
                @if (session('status'))<div class="mb-6 border-l-2 border-emerald-500 bg-emerald-50 px-5 py-4 text-xs text-emerald-700" role="status">{{ session('status') }}</div>@endif

                <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-3 flex items-center gap-3 text-[10px] font-medium uppercase tracking-[0.16em] text-gray-400 before:h-px before:w-8 before:bg-brand-orange">Product catalogue</p>
                        <h2 class="text-3xl font-medium tracking-[-0.035em]">Manage <span class="text-gray-400">products</span></h2>
                        <p class="mt-3 max-w-xl text-xs leading-6 text-gray-500">Products are organized using the categories created in your admin catalogue.</p>
                    </div>
                    <a href="{{ route('admin.products.create') }}" class="inline-flex h-12 items-center justify-center bg-brand-orange px-7 text-[10px] font-semibold uppercase tracking-[0.12em] text-white transition hover:bg-brand-orange-hover">Add product</a>
                </div>

                @if ($categories->isNotEmpty())
                    <nav class="mb-8 flex flex-wrap gap-2 rounded border border-gray-200 bg-white p-3 shadow-sm" aria-label="Filter products by category">
                        <a href="{{ route('admin.products.index') }}" class="rounded px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wide {{ $selectedCategory ? 'text-gray-500 hover:text-brand-orange' : 'bg-brand-dark text-white' }}">All <span class="ml-1 opacity-60">{{ $categories->sum('products_count') }}</span></a>
                        @foreach ($categories as $category)
                            <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="rounded px-4 py-2.5 text-[10px] font-semibold uppercase tracking-wide {{ $selectedCategory?->is($category) ? 'bg-brand-orange text-white' : 'text-gray-500 hover:bg-gray-100 hover:text-brand-dark' }}">{{ $category->name }} <span class="ml-1 opacity-60">{{ $category->products_count }}</span></a>
                        @endforeach
                    </nav>
                @endif

                @forelse ($displayCategories as $category)
                    <section class="mb-8 overflow-hidden rounded border border-gray-200 bg-white shadow-sm last:mb-0">
                        <header class="flex flex-col gap-3 border-b border-gray-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-xl font-medium">{{ $category->name }}</h3>
                                <span class="rounded-full px-2.5 py-1 text-[9px] font-semibold uppercase {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $category->is_active ? 'Shop visible' : 'Category hidden' }}</span>
                            </div>
                            <p class="text-[10px] uppercase tracking-[0.14em] text-gray-400">{{ $category->products->count() }} {{ Str::plural('product', $category->products->count()) }}</p>
                        </header>

                        @if ($category->products->isNotEmpty())
                            <div class="grid gap-px bg-gray-200 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                                @foreach ($category->products as $product)
                                    <article class="group min-w-0 bg-white p-5 sm:p-6">
                                        <div class="relative mb-5 aspect-[4/3] overflow-hidden bg-gray-100">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.035]">
                                            <div class="absolute left-3 top-3 flex flex-wrap gap-2">
                                                <span class="rounded bg-white/95 px-2.5 py-1.5 text-[8px] font-semibold uppercase shadow-sm {{ $product->is_active ? 'text-emerald-700' : 'text-gray-500' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
                                                @if ($product->is_featured)<span class="rounded bg-brand-orange px-2.5 py-1.5 text-[8px] font-semibold uppercase text-white shadow-sm">Featured</span>@endif
                                            </div>
                                        </div>
                                        <p class="mb-2 truncate text-[9px] uppercase tracking-[0.12em] text-gray-400">{{ $product->sku ?: 'No SKU' }} / Order {{ str_pad((string) $product->sort_order, 2, '0', STR_PAD_LEFT) }}</p>
                                        <h4 class="truncate font-semibold">{{ $product->name }}</h4>
                                        <div class="mt-3 flex flex-wrap items-baseline gap-2">
                                            <span class="text-sm font-semibold">LKR {{ number_format((float) $product->price, 2) }}</span>
                                            @if ($product->compare_at_price)<span class="text-[9px] text-gray-400 line-through">LKR {{ number_format((float) $product->compare_at_price, 2) }}</span>@endif
                                        </div>
                                        <a href="{{ route('admin.feedback.index', ['product' => $product->id]) }}" class="mt-4 flex items-center justify-between rounded bg-[#f1f3f2] px-3 py-2.5 text-[9px] font-semibold uppercase tracking-wide text-gray-500 transition hover:bg-brand-dark hover:text-white"><span>{{ $product->reviews_count }} reviews / {{ $product->questions_count }} questions</span><span aria-hidden="true">&rarr;</span></a>
                                        <div class="mt-5 grid grid-cols-2 gap-2 border-t border-gray-200 pt-5 {{ $product->is_active && $category->is_active ? 'sm:grid-cols-3' : '' }}">
                                                @if ($product->is_active && $category->is_active)<a href="{{ route('product.show', $product) }}" target="_blank" rel="noopener noreferrer" class="flex h-10 items-center justify-center border border-gray-300 text-[9px] font-semibold uppercase tracking-wide transition hover:border-brand-orange hover:text-brand-orange">View</a>@endif
                                            <a href="{{ route('admin.products.edit', $product) }}" class="flex h-10 items-center justify-center border border-gray-300 text-[9px] font-semibold uppercase tracking-wide transition hover:border-brand-orange hover:text-brand-orange">Edit</a>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="post" data-confirm="Delete {{ $product->name }}? This will remove it from the frontend Shop.">@csrf @method('DELETE')<button class="h-10 w-full border border-red-200 text-[9px] font-semibold uppercase tracking-wide text-red-600 transition hover:bg-red-600 hover:text-white">Delete</button></form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="px-6 py-12 text-center"><p class="text-sm font-medium">No products in {{ $category->name }}.</p><a href="{{ route('admin.products.create', ['category' => $category->id]) }}" class="mt-3 inline-block text-[10px] font-semibold uppercase tracking-wide text-brand-orange">Add the first product</a></div>
                        @endif
                    </section>
                @empty
                    <section class="rounded border border-gray-200 bg-white px-6 py-20 text-center shadow-sm">
                        <p class="text-xl font-medium">Create a category first</p>
                        <p class="mt-3 text-xs text-gray-500">Every product must belong to a category before it can be added.</p>
                        <a href="{{ route('admin.categories.index') }}" class="mt-7 inline-flex h-12 items-center bg-brand-orange px-7 text-[10px] font-semibold uppercase tracking-wide text-white">Manage categories</a>
                    </section>
                @endforelse
            </main>
        </div>
    </div>
</body>
</html>
