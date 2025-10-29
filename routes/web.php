<?php
    
use Illuminate\Support\Facades\Route;
    
use App\Http\Controllers\UserController;
     
Route::get('user-search', [UserController::class, 'index']);
Route::get('search-autocomplete', [UserController::class, 'search'])->name('search');
Route::post('save-form', [UserController::class, 'store'])->name('store');