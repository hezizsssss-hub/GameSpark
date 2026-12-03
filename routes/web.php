<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameOrder;

//crud
Route::get('/', [GameController::class, 'index'])->name('games')->middleware('auth');
Route::get('/games/{game}', [GameController::class, 'showdetails'])->name('games.show');

Route::get('/details/{game}', [GameController::class, 'showdetails'])->name('games.details');

Route::get('/admin', [GameController::class, 'index'])->name('admin');
Route::resource('/admin/games', GameController::class)->except(['index', 'show']);

// view
Route::get('/over_ons', function () {return view('over_ons');})->name('over_ons');
Route::get('/user', function () {return view('user');})->name('user');

// login
Route::get('/login', function () {return view('login');})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/create', function () {return view('create');})->name('create');
Route::get('/update', function () {return view('update');})->name('update');

//buying
Route::get('/basket', [GameOrder::class, 'index'])->name('cart');
Route::post('/basket/add/{game}', [GameOrder::class, 'add'])->name('cart.add');
Route::delete('/basket/remove/{game}', [GameOrder::class, 'remove'])->name('cart.remove');

Route::post('/basket/buy', [GameOrder::class, 'buy'])->name('cart.buy');


//resource make alle 7 crud functies welke kun je gebruiken ook om roepen in blade filen
