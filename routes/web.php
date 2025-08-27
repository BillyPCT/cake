<?php

use App\Http\Controllers\authentikasicontroller;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\MenuController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication Routes
Route::get('/register', [authentikasicontroller::class, 'register'])->name('register');
Route::post('/registerproses', [authentikasicontroller::class, 'registerproses'])->name('registerproses');

Route::get('/', [authentikasicontroller::class, 'login'])->name('login');
Route::post('/loginproses', [authentikasicontroller::class, 'loginproses'])->name('loginproses');

Route::get('home', [authentikasicontroller::class, 'home'])->name('home')->middleware('auth');
Route::get('logout', [authentikasicontroller::class, 'logout'])->name('actionlogout')->middleware('auth');

// Dashboard Pages - Direct view routes (lebih simple)
Route::middleware(['auth'])->group(function () {
    // Dashboard utama - redirect berdasarkan role
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect('/dashboard_admin');
        } else {
            return redirect('/dashboard_home');
        }
    })->name('dashboard');

    // Dashboard pages untuk semua user
    Route::get('/dashboard_home', function () {
        return view('dashboard.dashboard_home');
    })->name('dashboard_home');

    Route::get('/dashboard_menu', function () {
        return view('dashboard.dashboard_menu');
    })->name('dashboard_menu');

    Route::get('/dashboard_contactus', function () {
        return view('dashboard.dashboard_contactus');
    })->name('dashboard_contactus');
});
Route::get('dashboard_menu', [MenuController::class, 'dashboard_menu'])->name('dashboard.dashboard_menu');


// Cart Routes - Untuk semua authenticated users
Route::middleware(['auth'])->group(function () {
    Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('add.to.cart');
    Route::get('/dashboard_cart', [CartController::class, 'viewCart'])->name('dashboard_cart');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout Route
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

// Customer Routes - Hanya untuk customer
Route::middleware(['auth'])->group(function () {
    // Semua user bisa lihat pesanan mereka sendiri, tidak perlu role:customer
    Route::get('/pesanan', [OrderManagementController::class, 'customerOrders'])->name('pesanan.index');
});

// Admin Routes - Hanya untuk admin
Route::middleware(['auth', 'role:admin'])->group(function () {


Route::get('/daftaradmin', [authentikasicontroller::class, 'daftaradmin'])->name('auth.daftaradmin');
Route::post('/daftaradminproses', [authentikasicontroller::class, 'daftaradminproses'])->name('daftaradminproses');

Route::get('/menu', [MenuController::class, 'menu'])->name('menu.menu');
Route::post('/tambahmenuproses', [MenuController::class, 'tambahmenuproses'])->name('tambahmenuproses');
Route::patch('/menuedit', [MenuController::class, 'menuedit'])->name('menu.edit');
Route::delete('/menudestroy', [MenuController::class, 'menudestroy'])->name('menu.destroy');




    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
    // Dashboard admin
    Route::get('/dashboard_admin', [OrderManagementController::class, 'index'])->name('dashboard.admin');

    // Alternative admin routes (backup)
    Route::get('/admin-dashboard', [OrderManagementController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::get('/admin/pesanan', [OrderManagementController::class, 'index'])->name('admin.pesanan');

    // Admin pesanan management
    Route::patch('/pesanan/{id}/status', [OrderManagementController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::delete('/pesanan/{id}', [OrderManagementController::class, 'destroy'])->name('pesanan.destroy');
});

// Shared routes for all authenticated users
Route::middleware(['auth'])->group(function () {
    Route::post('/pesanan', [OrderManagementController::class, 'store'])->name('pesanan.store');
});



// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';