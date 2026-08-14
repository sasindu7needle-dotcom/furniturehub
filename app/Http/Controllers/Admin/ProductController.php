<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->with(['products' => fn ($query) => $query->withCount(['reviews', 'questions'])->orderBy('sort_order')->orderBy('name')])
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $selectedCategory = $categories->firstWhere('id', $request->integer('category'));
        $displayCategories = $selectedCategory ? collect([$selectedCategory]) : $categories;

        return view('admin.products.index', compact('categories', 'displayCategories', 'selectedCategory'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product,
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $category = Category::findOrFail($data['category_id']);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image_path'] = $request->file('image')->store('products/'.$category->slug.'/main', 'uploads');
        $data['gallery_images'] = $this->storeGalleryImages($request, $category->slug);
        Product::create($data);

        return redirect()->route('admin.products.index', ['category' => $data['category_id']])->with('status', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request, $product);
        $category = Category::findOrFail($data['category_id']);

        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product);
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products/'.$category->slug.'/main', 'uploads');
            $this->deleteUploadedImage($product);
        } elseif ($product->category_id !== $category->id && $this->isUploadedImage($product)) {
            $data['image_path'] = $this->moveUploadedImage($product->image_path, $category->slug, 'main');
        }

        if ($request->hasFile('gallery_images')) {
            $data['gallery_images'] = $this->storeGalleryImages($request, $category->slug);
            $this->deleteUploadedGalleryImages($product);
        } elseif ($request->boolean('remove_gallery')) {
            $this->deleteUploadedGalleryImages($product);
            $data['gallery_images'] = null;
        } elseif ($product->category_id !== $category->id && filled($product->gallery_images)) {
            $data['gallery_images'] = collect($product->gallery_images)
                ->map(fn (string $path) => $this->isUploadedPath($path) ? $this->moveUploadedImage($path, $category->slug, 'gallery') : $path)
                ->values()
                ->all();
        }

        $product->update($data);

        return redirect()->route('admin.products.index', ['category' => $product->category_id])->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $categoryId = $product->category_id;
        $this->deleteUploadedImage($product);
        $this->deleteUploadedGalleryImages($product);
        $product->delete();

        return redirect()->route('admin.products.index', ['category' => $categoryId])->with('status', 'Product deleted successfully.');
    }

    private function validatedData(Request $request, ?Product $product = null): array
    {
        $imageRules = $product
            ? ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120']
            : ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'];

        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products')->ignore($product)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'compare_at_price' => ['nullable', 'numeric', 'gte:price', 'max:9999999999.99'],
            'stock_quantity' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'color_name' => ['nullable', 'string', 'max:100'],
            'colors' => ['nullable', 'array', 'max:8'],
            'colors.*' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'delivery_information' => ['nullable', 'string', 'max:255'],
            'shipping_information' => ['nullable', 'string', 'max:255'],
            'specifications' => ['nullable', 'string', 'max:4000'],
            'product_details' => ['nullable', 'string', 'max:4000'],
            'returns_information' => ['nullable', 'string', 'max:4000'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image' => $imageRules,
            'gallery_images' => ['nullable', 'array', 'max:5'],
            'gallery_images.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'remove_gallery' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $data['color_options'] = collect($data['colors'] ?? [])->filter()->values()->all();
        unset($data['image'], $data['gallery_images'], $data['remove_gallery'], $data['colors']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sku'] = ($data['sku'] ?? null) ?: null;
        $data['compare_at_price'] = ($data['compare_at_price'] ?? null) ?: null;
        $data['stock_quantity'] = filled($data['stock_quantity'] ?? null) ? (int) $data['stock_quantity'] : null;

        return $data;
    }

    private function categories()
    {
        return Category::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    private function uniqueSlug(string $name, ?Product $product = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (Product::query()->when($product, fn ($query) => $query->whereKeyNot($product->getKey()))->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    private function deleteUploadedImage(Product $product): void
    {
        if ($this->isUploadedImage($product)) {
            Storage::disk('uploads')->delete($product->image_path);
        }
    }

    private function isUploadedImage(Product $product): bool
    {
        return $this->isUploadedPath($product->image_path);
    }

    private function isUploadedPath(?string $path): bool
    {
        return filled($path) && ! Str::startsWith($path, 'images/');
    }

    private function storeGalleryImages(Request $request, string $categorySlug): ?array
    {
        if (! $request->hasFile('gallery_images')) {
            return null;
        }

        return collect($request->file('gallery_images'))
            ->map(fn ($image) => $image->store('products/'.$categorySlug.'/gallery', 'uploads'))
            ->all();
    }

    private function deleteUploadedGalleryImages(Product $product): void
    {
        $paths = collect($product->gallery_images)->filter(fn (?string $path) => $this->isUploadedPath($path))->all();

        if ($paths !== []) {
            Storage::disk('uploads')->delete($paths);
        }
    }

    private function moveUploadedImage(string $oldPath, string $categorySlug, string $folder): string
    {
        $newPath = 'products/'.$categorySlug.'/'.$folder.'/'.basename($oldPath);

        if ($newPath !== $oldPath && Storage::disk('uploads')->exists($oldPath)) {
            Storage::disk('uploads')->makeDirectory(dirname($newPath));
            Storage::disk('uploads')->move($oldPath, $newPath);

            return $newPath;
        }

        return $oldPath;
    }
}
