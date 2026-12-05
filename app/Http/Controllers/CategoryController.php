<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validatedData['search'] ?? '');
        //bersihkan spasi

        $categoriesQuery = Category::query()
            ->withCount('products')
            ->orderBy('category_name');

        if ($search !== '') {
            $categoriesQuery->where('category_name', 'like', '%' . $search . '%');
        }

        $categories = $categoriesQuery
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'category_name' => ['required', 'string', 'max:255', 'unique:categories,category_name'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $request->file('image')->store('categories', 'public');
        $validatedData['image'] = Storage::disk('public')->url($imagePath);

        Category::create($validatedData);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function show(Request $request, Category $category): View
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($validatedData['search'] ?? '');
        $category->loadCount('products');

        $products = $category->products()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('product_name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('product_name')
            ->get();

        return view('categories.show', compact('category', 'products', 'search'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validatedData = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'category_name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = $category->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
            $validatedData['image'] = Storage::disk('public')->url($imagePath);
        } else {
            unset($validatedData['image']);
        }

        $category->update($validatedData);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        $image = $category->image;
        $category->delete();
        $this->deleteStoredImage($image);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function deleteStoredImage(?string $image): void
    {
        if ($image === null) {
            return;
        }

        $imagePath = parse_url($image, PHP_URL_PATH);

        if (! is_string($imagePath) || ! str_starts_with($imagePath, '/storage/')) {
            return;
        }

        Storage::disk('public')->delete(substr($imagePath, strlen('/storage/')));
    }
}
