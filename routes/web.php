<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Product;
use App\Models\Service;
use App\Models\Schedule;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::query()->withCount('products')->orderBy('category_name')->get();
    $products = Product::query()->with('category')->orderByDesc('id')->limit(10)->get();
    $services = Service::query()->get()->keyBy('service_name');
    $schedules = Schedule::query()->get()->keyBy('day');
    $days = Schedule::DAYS;

    return view('home', compact('categories', 'products', 'services', 'schedules', 'days'));
})->name('home');

Route::get('/kategori/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');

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
    Route::resource('/admin/products', ProductController::class)
        ->names('admin.products');

    // CRUD status layanan.
    Route::resource('/admin/services', ServiceController::class)
        ->except(['show'])
        ->names('admin.services');

    // CRUD jadwal operasional.
    Route::resource('/admin/schedules', ScheduleController::class)
        ->except(['show'])
        ->names('admin.schedules');

    // CRUD pemasukan.
    Route::resource('/admin/incomes', IncomeController::class)
        ->except(['show'])
        ->names('admin.incomes');

    // CRUD pengeluaran.
    Route::resource('/admin/expenses', ExpenseController::class)
        ->except(['show'])
        ->names('admin.expenses');

});
