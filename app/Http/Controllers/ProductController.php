<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Menampilkan semua data produk.
     */
    public function index(Request $request): View
    {
        //admin searching product
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validatedData['search'] ?? '');
        //untuk mengambil kata pencarian dan membersihkan spasi

        $productsQuery = Product::query()
            ->with('category')
            ->orderByDesc('id');

        if ($search !== '') {
            $productsQuery->where('product_name', 'like', '%'.$search.'%');
        }

        $products = $productsQuery
            ->paginate(10)
            ->withQueryString();
            //mempertahankan pencarian ketika admin berpindah halaman

        return view('admin.products.index', compact('products', 'search'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create(): View
    {
        $categories = Category::query()
            ->orderBy('category_name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Menyimpan data produk.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $this->validateProductData($request);

        if ($request->hasFile('image')) {
            // memeriksa apakah admin mengirimkan file gambar
            $imagePath = $request->file('image')->store('products', 'public');
            /** @var FilesystemAdapter $publicDisk */
            $publicDisk = Storage::disk('public');
            $validatedData['image'] = $publicDisk->url($imagePath);
        }

        Product::create($validatedData);

        return redirect()->route('admin.products.index')
            ->with('success', 'Berhasil menambahkan produk.');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product): View
    {
        $categories = Category::query()
            ->orderBy('category_name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Mengubah data produk.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validatedData = $this->validateProductData($request);
        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            /** @var FilesystemAdapter $publicDisk */
            $publicDisk = Storage::disk('public');
            $validatedData['image'] = $publicDisk->url($imagePath);
        } else {
            unset($validatedData['image']);
        }

        $product->update($validatedData);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Berhasil mengubah data produk.');
    }

    /**
     * Menghapus data produk.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;

        $product->delete();
        $this->deleteStoredImage($image);

        return redirect()->route('admin.products.index')
            ->with('success', 'Berhasil menghapus produk.');
    }

    /**
     * Menampilkan halaman detail produk.
     */
    public function show(Product $product): View
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }

    /**
     * Membuat transaksi (checkout) lalu arahkan ke halaman pembayaran.
     */
    public function purchase(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $product->stock],
        ]);

        $quantity = (int) $validated['quantity'];

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'order_id' => 'SRN-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'total_amount' => ((float) $product->price) * $quantity,
            'payment_status' => 'pending',
        ]);

        return redirect()->route('transactions.show', $transaction);
    }

    /**
     * Validates product fields and resolves either an existing or a new category.
     *
     * @return array<string, mixed>
     */
    private function validateProductData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'min:3', 'max:150'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);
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
