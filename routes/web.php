<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Product;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::query()->withCount('products')->orderBy('category_name')->get();
    $products = Product::query()->with('category')->orderByDesc('id')->limit(10)->get();
    $services = Service::query()->get()->keyBy('service_name');
    $schedules = Schedule::query()->get()->keyBy('day');
    $days = Schedule::DAYS; // hari di model Schedule

    return view('home', compact('categories', 'products', 'services', 'schedules', 'days'));
})->name('home');

Route::get('/kategori/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// Login dan register.
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [UserController::class, 'login'])->name('login.store');
Route::get('/register', [UserController::class, 'create'])->name('register');
Route::post('/register', [UserController::class, 'store'])->name('register.store');

// Logout.
Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman admin.
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        $categoryCount = Category::query()->count();
        $productCount = Product::query()->count();
        $incomeTotal = Income::query()->sum('amount');
        $expenseTotal = Expense::query()->sum('amount');

        return view('admin.dashboard', compact(
            'categoryCount',
            'productCount',
            'incomeTotal',
            'expenseTotal',
        ));
    })
        ->name('admin.dashboard');

    // CRUD Kategori.
    Route::resource('/admin/categories', CategoryController::class)
        ->except(['show'])
        ->names('admin.categories');

    // CRUD Produk.
    Route::post('/admin/products/{product}/purchase', [ProductController::class, 'purchase'])
        ->name('admin.products.purchase');
    Route::resource('/admin/products', ProductController::class)
        ->names('admin.products');

    // Transaksi / pembayaran Midtrans.
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])
        ->name('transactions.show');
    Route::get('/transactions/{transaction}/export-pdf', [TransactionController::class, 'exportPdf'])
        ->name('transactions.export');
    Route::post('/transactions/{transaction}/success', [TransactionController::class, 'success'])
        ->name('transactions.success');

    // CRUD status layanan.
    Route::patch('/admin/services/{service}/status', [ServiceController::class, 'updateStatus'])
        ->name('admin.services.status');
    Route::resource('/admin/services', ServiceController::class)
        ->except(['show'])
        ->names('admin.services');

    // CRUD jadwal operasional.
    Route::resource('/admin/schedules', ScheduleController::class)
        ->except(['show'])
        ->names('admin.schedules');

    // CRUD pemasukan.
    Route::get('/admin/incomes/export-excel', [ExportController::class, 'exportIncomes'])
        ->name('admin.incomes.export');
    Route::get('/admin/incomes/{income}/export-pdf', [ExportController::class, 'exportIncome'])
        ->name('admin.incomes.receipt');
    Route::resource('/admin/incomes', IncomeController::class)
        ->except(['show'])
        ->names('admin.incomes');

    // CRUD pengeluaran.
    Route::resource('/admin/expenses', ExpenseController::class)
        ->except(['show'])
        ->names('admin.expenses');

});

Route::post('/midtrans/callback', [TransactionController::class, 'receive'])->name('midtrans.callback');
