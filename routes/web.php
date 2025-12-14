<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserPanelController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('product', function () {
    return view('admin.product');
});
Route::get('/index', [AdminPanelcontroller::class, 'index'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// adminpanel
// product
Route::get('product', [AdminPanelController::class, 'product'])->middleware('auth');
Route::post('addproduct', [AdminPanelController::class, 'addproduct'])->middleware('auth');
Route::get('editproduct/{id}', [AdminPanelController::class, 'editproduct']);
Route::post('updateproduct/{id}', [AdminPanelController::class, 'updateproduct'])->middleware('auth');
Route::get('deleteproduct/{id}', [Controller::class, 'destroy'])->middleware('auth');
Route::get('editproductentry/{id}', [AdminPanelController::class, 'editproductentry'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');


// pincode
Route::get('booking_search', [AdminPanelController::class, 'booking_search'])->middleware('auth')->name('admin.booking_search');
Route::patch('booking/{booking}/arrived', [AdminPanelController::class, 'markArrived'])->name('admin.booking.arrived');
Route::patch('booking/{booking}/cancel', [AdminPanelController::class, 'markCancelled'])->name('admin.booking.cancel');



Route::get('image', [AdminPanelController::class, 'image'])->middleware('auth');

//product entry
Route::get('productentry', [AdminPanelcontroller::class, 'productentry'])->middleware('auth');
Route::post('addproductentry', [AdminPanelcontroller::class, 'addproductentry'])->middleware('auth');
Auth::routes();

Route::get('/index', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');


//
Route::get('editproductentry/{id}', [AdminPanelController::class, 'editproductentry'])->middleware('auth');
Route::post('updateproductentry/{id}', [AdminPanelController::class, 'updateproductentry'])->middleware('auth');
Route::get('deleteproductentry/{id}', [AdminPanelController::class, 'remove'])->middleware('auth');
Auth::routes();

Route::get('/index', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Admin Dashboard Route (protected by middleware)
Route::middleware(['auth', 'can:access-admin-index'])->group(function () {
    Route::get('/admin/index', function () {
        return view('admin.index'); // Create this view: resources/views/admin/index.blade.php
    })->name('admin.index');
});

Route::middleware(['auth', 'can:access-userpanel-userindex'])->group(function () {
    Route::get('/userpanel/userindex', function () {
        return view('userpanel.userindex'); // Create this view: resources/views/admin/index.blade.php
    })->name('userpanel.userindex');
});
Route::get('/index', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/shop', [AdminPanelController::class, 'shop']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('userindex', [UserPanelcontroller::class, 'userindex'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('contact', [UserPanelcontroller::class, 'contact'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('about', [UserPanelcontroller::class, 'about'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('booking', [UserPanelcontroller::class, 'booking'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::post('/booking/store', [UserPanelController::class, 'storeBooking'])->name('booking.store');

Route::get('menu', [UserPanelcontroller::class, 'menu'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('service', [UserPanelcontroller::class, 'service'])->middleware('auth');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');
Auth::routes();
