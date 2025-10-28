<?php

use App\Models\Menu;
use App\Models\User;
use App\Models\Order;
use App\Models\Table;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login',[AuthController::class,'index'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('auth.login');

Route::middleware('auth')->group(function() {
    Route::post('/logout',[AuthController::class,'logout'])->name('auth.logout');
    Route::get('dashboard', function() {
        $menus = Menu::count();
        $orders = Order::count();
        $tables = Table::count(); 
        $transactions = Transaction::count();
        $users = User::count();
        return view('index', compact('menus','orders','tables','transactions','users'));
    })->name('index');
});

Route::resource('menus',MenuController::class);
Route::resource('customers',CustomerController::class);
Route::resource('orders',OrderController::class);
Route::resource('tables',TableController::class);
Route::resource('transactions',TransactionController::class);
Route::resource('users',UserController::class);