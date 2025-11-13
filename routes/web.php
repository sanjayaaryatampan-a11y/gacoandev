<?php
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/user',
[UserController::class, 'index'])
->name('users.index');

Route::get('/user/create',
[UserController::class, 'create'])
->name('users.create');

Route::post('/user/store',
[UserController::class, 'store'])
->name('users.store');
