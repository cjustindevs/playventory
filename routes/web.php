<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('home');

// Dashboard - Redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    return redirect()->route('borrower.catalog');
})->middleware(['auth', 'verified'])->name('dashboard');

// Temporary placeholder routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    Route::get('/borrower/catalog', function () {
        return view('borrower.catalog');
    })->name('borrower.catalog');
});

require __DIR__.'/auth.php';