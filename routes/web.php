<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AddUserController;

Route::get('/', function () {
    return view('welcome');
});

// vendor Routes
Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('vendor/dashboard', function(){
        return view('vendor.vendor');
    })->name('vendorDashboard');    
    Route::get('vendor/product', function(){
        return view('vendor.product');
    })->name('vendorProduct');    
    Route::get('vendor/items', function(){
        return view('vendor.item');
    })->name('vendorItems');    
});


// Admin Routes
Route::middleware(['auth', 'role:1'])->group(function () {
    // Route::get('admin/dashboard', function(){
    //     return view('admin.admin');
    // })->name('adminDashboard');   
    Route::get('admin/dashboard', [AddUserController::class, 'index'])->name('adminDashboard');
    Route::get('admin/adduser', function(){
        return view('admin.adduser');
    })->name('adminAddUser');   
});


// User Routes
Route::middleware(['auth', 'role:0'])->group(function () {
    Route::get('user/dashboard', function(){
        return view('user.dashboard');
    })->name('userDashboard');    
    Route::get('user/inbox', function(){
        return view('user.inbox');
    })->name('userInbox');    


});


// Route::get('dashboard', function () {
//     return view('user.dashboard');
// })->middleware(['auth', 'verified'])->name('userDashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
