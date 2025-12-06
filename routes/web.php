<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('home');
});

Route::post('/register', [UserController::class,'register']);
Route::post('/login',[UserController::class, 'login']);
Route::post('/logout',[UserController::class,'logout']);

Route::get('/profile/edit', [UserController::class,'edit'])->middleware('auth');
Route::post('/profile/edit',[UserController::class,'update'])->middleware('auth');
Route::post('/profile/delete', [UserController::class, 'destroy'])->middleware('auth');