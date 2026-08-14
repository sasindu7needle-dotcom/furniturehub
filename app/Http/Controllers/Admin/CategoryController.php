<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('status', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedData($request, $category);
        $oldSlug = $category->slug;
        if ($category->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $category);
        }
        $category->update($data);

        if ($oldSlug !== $category->slug) {
            $this->moveProductImages($category);
        }

        return redirect()->route('admin.categories.index')->with('status', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')->withErrors(['category' => 'Move or delete the products in '.$category->name.' before deleting this category.']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted successfully.');
    }

    private function validatedData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category)],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function uniqueSlug(string $name, ?Category $category = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $suffix = 2;
        while (Category::query()->when($category, fn ($query) => $query->whereKeyNot($category->getKey()))->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    private function moveProductImages(Category $category): void
    {
        foreach ($category->products()->get() as $product) {
            $changes = [];

            if (filled($product->image_path) && ! Str::startsWith($product->image_path, 'images/')) {
                $newPath = 'products/'.$category->slug.'/main/'.basename($product->image_path);

                if ($newPath !== $product->image_path && Storage::disk('uploads')->exists($product->image_path)) {
                    Storage::disk('uploads')->makeDirectory(dirname($newPath));
                    Storage::disk('uploads')->move($product->image_path, $newPath);
                    $changes['image_path'] = $newPath;
                }
            }

            $gallery = collect($product->gallery_images)->map(function (string $path) use ($category) {
                if (Str::startsWith($path, 'images/')) {
                    return $path;
                }

                $newPath = 'products/'.$category->slug.'/gallery/'.basename($path);
                if ($newPath !== $path && Storage::disk('uploads')->exists($path)) {
                    Storage::disk('uploads')->makeDirectory(dirname($newPath));
                    Storage::disk('uploads')->move($path, $newPath);

                    return $newPath;
                }

                return $path;
            })->values()->all();

            if ($gallery !== ($product->gallery_images ?? [])) {
                $changes['gallery_images'] = $gallery;
            }

            if ($changes !== []) {
                $product->update($changes);
            }
        }
    }
}
