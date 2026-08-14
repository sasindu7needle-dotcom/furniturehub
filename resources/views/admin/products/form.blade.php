<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $product->exists ? 'Edit Product' : 'Add Product' }} | Furniture Hub Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f1f3f2] font-sans text-brand-dark antialiased">
    @php
        $editing = $product->exists;
        $defaultColors = ['#cf834e', '#777662', '#59685b', '#ad4f45', '#aaa28a'];
        $savedColors = is_null($product->color_options) ? $defaultColors : $product->color_options;
        $productColors = old('colors_submitted') ? old('colors', []) : $savedColors;
        $productColors = array_values(array_slice($productColors, 0, 8));
    @endphp
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        @include('admin.partials.sidebar', ['activePage' => 'products', 'showMobile' => false])
        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-20 items-center gap-4 border-b border-gray-200 bg-white/95 px-5 backdrop-blur sm:px-8 lg:h-24 lg:px-10 xl:px-14">
                <div class="lg:hidden">@include('admin.partials.sidebar', ['activePage' => 'products', 'showDesktop' => false])</div>
                <div><p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-gray-400">Products</p><h1 class="mt-1 text-lg font-semibold sm:text-xl">{{ $editing ? 'Edit product' : 'Add product' }}</h1></div>
            </header>

            <main class="px-5 py-8 sm:px-8 lg:px-10 lg:py-12 xl:px-14">
                <div class="mx-auto max-w-5xl">
                    <a href="{{ route('admin.products.index') }}" class="mb-7 inline-block text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-500 hover:text-brand-orange">&larr; Back to products</a>

                    <section class="overflow-hidden rounded border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 px-6 py-7 sm:px-10">
                            <p class="mb-3 text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Product details</p>
                            <h2 class="text-3xl font-medium tracking-[-0.035em]">{{ $editing ? 'Edit' : 'Create' }} <span class="text-gray-400">{{ $editing ? $product->name : 'a product' }}</span></h2>
                        </div>

                        <form action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" method="post" enctype="multipart/form-data" class="p-6 sm:p-10">
                            @csrf
                            @if ($editing) @method('PUT') @endif

                            @if ($errors->any())<div class="mb-7 border-l-2 border-red-500 bg-red-50 px-5 py-4 text-xs leading-5 text-red-700" role="alert">{{ $errors->first() }}</div>@endif

                            @if ($categories->isEmpty())
                                <div class="mb-7 border-l-2 border-amber-500 bg-amber-50 px-5 py-4 text-xs text-amber-800">Create a category before adding products. <a href="{{ route('admin.categories.index') }}" class="font-semibold underline">Manage categories</a></div>
                            @endif

                            <div class="grid gap-7 lg:grid-cols-[1fr_0.72fr]">
                                <div class="space-y-6">
                                    <div><label for="name" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Product name *</label><input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="150" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="e.g. Cane Lounge Chair"></div>
                                    <div><label for="description" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Description</label><textarea id="description" name="description" rows="6" maxlength="2000" class="w-full resize-y border border-gray-300 px-4 py-3 text-sm leading-6 outline-none focus:border-brand-orange" placeholder="Product materials, construction, and use...">{{ old('description', $product->description) }}</textarea></div>
                                    <div class="grid gap-6 sm:grid-cols-2">
                                        <div><label for="category_id" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Category *</label><select id="category_id" name="category_id" required class="h-13 w-full border border-gray-300 bg-white px-4 text-sm outline-none focus:border-brand-orange"><option value="">Choose category</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?: request('category')) === $category->id)>{{ $category->name }}{{ $category->is_active ? '' : ' (Hidden)' }}</option>@endforeach</select></div>
                                        <div><label for="sku" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">SKU</label><input id="sku" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="80" class="h-13 w-full border border-gray-300 px-4 text-sm uppercase outline-none focus:border-brand-orange" placeholder="e.g. FHC-101"></div>
                                    </div>
                                    <div class="grid gap-6 sm:grid-cols-2">
                                        <div><label for="price" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Selling price (LKR) *</label><input id="price" name="price" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('price', $product->price) }}" required class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="9000.00"></div>
                                        <div><label for="compare_at_price" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Original price (LKR)</label><input id="compare_at_price" name="compare_at_price" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="Optional"></div>
                                    </div>
                                </div>

                                <aside class="space-y-6">
                                    <div>
                                        <label for="image" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Product image {{ $editing ? '' : '*' }}</label>
                                        @if ($editing)<div class="mb-3 aspect-[4/3] overflow-hidden bg-gray-100"><img src="{{ $product->image_url }}" alt="Current image for {{ $product->name }}" class="h-full w-full object-cover"></div>@endif
                                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }} class="block w-full border border-gray-300 bg-white text-xs text-gray-500 file:mr-4 file:border-0 file:bg-brand-dark file:px-4 file:py-3 file:text-[9px] file:font-semibold file:uppercase file:tracking-wide file:text-white hover:file:bg-brand-orange">
                                        <p class="mt-2 text-[9px] leading-5 text-gray-400">JPG, PNG, or WEBP. Maximum 5 MB. A portrait or 2:3 image works best in the Shop.</p>
                                    </div>
                                    <div><label for="stock_quantity" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Stock quantity</label><input id="stock_quantity" name="stock_quantity" type="number" min="0" max="999999" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="Leave blank for made to order"><p class="mt-2 text-[9px] leading-5 text-gray-400">Use 0 for unavailable, or leave blank for made-to-order products.</p></div>
                                    <div><label for="sort_order" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Display order *</label><input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $product->sort_order ?: 0) }}" required class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange"></div>
                                    <div class="space-y-4 rounded bg-[#f1f3f2] p-5">
                                        <label class="flex cursor-pointer items-start gap-3 text-xs text-gray-600"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $editing ? $product->is_active : true)) class="mt-0.5 h-4 w-4 accent-[#c17d4b]"><span><strong class="block text-brand-dark">Show in frontend Shop</strong><span class="mt-1 block text-[10px] leading-5 text-gray-500">Hidden products remain available in admin.</span></span></label>
                                        <label class="flex cursor-pointer items-start gap-3 border-t border-gray-300 pt-4 text-xs text-gray-600"><input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured)) class="mt-0.5 h-4 w-4 accent-[#c17d4b]"><span><strong class="block text-brand-dark">Featured product</strong><span class="mt-1 block text-[10px] leading-5 text-gray-500">Places this item ahead of regular products.</span></span></label>
                                    </div>
                                </aside>
                            </div>

                            <section class="mt-10 border-t border-gray-200 pt-9">
                                <div class="mb-7">
                                    <p class="mb-3 text-[9px] font-semibold uppercase tracking-[0.16em] text-brand-orange">Product Single Page</p>
                                    <h3 class="text-2xl font-medium tracking-[-0.03em]">Presentation <span class="text-gray-400">and customer information</span></h3>
                                    <p class="mt-3 max-w-2xl text-xs leading-6 text-gray-500">These fields control the colours, delivery messages, expandable information, gallery, and search description on this product's frontend page.</p>
                                </div>

                                <div class="grid gap-7 lg:grid-cols-2">
                                    <div>
                                        <label for="color_name" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Selected finish / colour name</label>
                                        <input id="color_name" name="color_name" value="{{ old('color_name', $product->color_name) }}" maxlength="100" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="e.g. Natural Mahogany">
                                    </div>
                                    <div>
                                        <span class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Available colour swatches</span>
                                        <input type="hidden" name="colors_submitted" value="1">
                                        <div class="border border-gray-300 px-4 py-4" data-color-swatches data-max-colors="8">
                                            <div class="flex min-h-10 flex-wrap gap-3" data-color-list>
                                                @foreach ($productColors as $index => $color)
                                                    <div class="group relative flex items-center" data-color-item>
                                                        <input name="colors[]" type="color" value="{{ $color }}" class="h-10 w-12 cursor-pointer border border-gray-300 bg-white p-1" aria-label="Colour {{ $index + 1 }}">
                                                        <button type="button" data-remove-color class="absolute -right-2 -top-2 flex h-5 w-5 items-center justify-center rounded-full bg-brand-dark text-xs leading-none text-white shadow transition hover:bg-red-600" aria-label="Remove colour {{ $index + 1 }}">&times;</button>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-3">
                                                <button type="button" data-add-color class="border border-brand-dark px-4 py-2 text-[9px] font-semibold uppercase tracking-[0.1em] transition hover:bg-brand-dark hover:text-white disabled:cursor-not-allowed disabled:border-gray-300 disabled:text-gray-300">+ Add colour</button>
                                                <span class="text-[9px] text-gray-400" data-color-count>{{ count($productColors) }} of 8 colours</span>
                                            </div>
                                            <p class="mt-3 hidden text-[10px] text-gray-400" data-no-colors>No swatches selected. The colour selector will be hidden on the frontend.</p>
                                            <template data-color-template>
                                                <div class="group relative flex items-center" data-color-item>
                                                    <input name="colors[]" type="color" value="#c17d4b" class="h-10 w-12 cursor-pointer border border-gray-300 bg-white p-1">
                                                    <button type="button" data-remove-color class="absolute -right-2 -top-2 flex h-5 w-5 items-center justify-center rounded-full bg-brand-dark text-xs leading-none text-white shadow transition hover:bg-red-600">&times;</button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="delivery_information" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Delivery message</label>
                                        <input id="delivery_information" name="delivery_information" value="{{ old('delivery_information', $product->delivery_information) }}" maxlength="255" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="e.g. Delivery within 7–10 working days">
                                    </div>
                                    <div>
                                        <label for="shipping_information" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Shipping message</label>
                                        <input id="shipping_information" name="shipping_information" value="{{ old('shipping_information', $product->shipping_information) }}" maxlength="255" class="h-13 w-full border border-gray-300 px-4 text-sm outline-none focus:border-brand-orange" placeholder="e.g. Free shipping on orders over 50,000 LKR">
                                    </div>
                                    <div>
                                        <label for="specifications" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Specs &amp; Info</label>
                                        <textarea id="specifications" name="specifications" rows="6" maxlength="4000" class="w-full resize-y border border-gray-300 px-4 py-3 text-sm leading-6 outline-none focus:border-brand-orange" placeholder="Materials, measurements, care instructions...">{{ old('specifications', $product->specifications) }}</textarea>
                                    </div>
                                    <div>
                                        <label for="product_details" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Product Details</label>
                                        <textarea id="product_details" name="product_details" rows="6" maxlength="4000" class="w-full resize-y border border-gray-300 px-4 py-3 text-sm leading-6 outline-none focus:border-brand-orange" placeholder="Construction, finish, craftsmanship...">{{ old('product_details', $product->product_details) }}</textarea>
                                    </div>
                                    <div>
                                        <label for="returns_information" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Returns &amp; Exchanges</label>
                                        <textarea id="returns_information" name="returns_information" rows="6" maxlength="4000" class="w-full resize-y border border-gray-300 px-4 py-3 text-sm leading-6 outline-none focus:border-brand-orange" placeholder="Product-specific return and exchange terms...">{{ old('returns_information', $product->returns_information) }}</textarea>
                                    </div>
                                    <div>
                                        <label for="seo_description" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Search description</label>
                                        <textarea id="seo_description" name="seo_description" rows="6" maxlength="160" class="w-full resize-y border border-gray-300 px-4 py-3 text-sm leading-6 outline-none focus:border-brand-orange" placeholder="A concise summary for search engines and shared links...">{{ old('seo_description', $product->seo_description) }}</textarea>
                                        <p class="mt-2 text-[9px] text-gray-400">Maximum 160 characters.</p>
                                    </div>
                                </div>

                                <div class="mt-7 border border-gray-200 bg-[#f7f8f7] p-5 sm:p-7">
                                    <label for="gallery_images" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.1em] text-gray-500">Lifestyle gallery</label>
                                    @if ($editing && filled($product->gallery_images))
                                        <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-5">
                                            @foreach ($product->gallery_image_urls as $galleryImage)
                                                <div class="aspect-square overflow-hidden bg-gray-200"><img src="{{ $galleryImage }}" alt="Gallery image for {{ $product->name }}" class="h-full w-full object-cover"></div>
                                            @endforeach
                                        </div>
                                    @endif
                                    <input id="gallery_images" name="gallery_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="block w-full border border-gray-300 bg-white text-xs text-gray-500 file:mr-4 file:border-0 file:bg-brand-dark file:px-4 file:py-3 file:text-[9px] file:font-semibold file:uppercase file:tracking-wide file:text-white hover:file:bg-brand-orange">
                                    <p class="mt-2 text-[9px] leading-5 text-gray-400">Choose up to five JPG, PNG, or WEBP images, maximum 5 MB each. Uploading new files replaces the current gallery.</p>
                                    @if ($editing && filled($product->gallery_images))
                                        <label class="mt-4 flex cursor-pointer items-center gap-3 text-xs text-gray-600"><input name="remove_gallery" type="checkbox" value="1" class="h-4 w-4 accent-[#c17d4b]"><span>Remove the current gallery and use the website defaults</span></label>
                                    @endif
                                </div>
                            </section>

                            <div class="mt-9 flex flex-col gap-3 border-t border-gray-200 pt-7 sm:flex-row">
                                <button @disabled($categories->isEmpty()) class="h-12 bg-brand-orange px-8 text-[10px] font-semibold uppercase tracking-[0.12em] text-white transition hover:bg-brand-orange-hover disabled:cursor-not-allowed disabled:bg-gray-300">{{ $editing ? 'Save changes' : 'Create product' }}</button>
                                <a href="{{ route('admin.products.index') }}" class="flex h-12 items-center justify-center border border-gray-300 px-8 text-[10px] font-semibold uppercase tracking-[0.12em]">Cancel</a>
                            </div>
                        </form>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
