<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('login');
});


Route::prefix('admin')->name('admin.')->middleware('auth','isAdmin')->group(function () {
    //Dashboard
    Route::get('/', 'admin\DashboardController@index')->name('home');

    Route::resource('admins','admin\admins\AdminController');
    Route::resource('users','admin\users\UserController');

});

require __DIR__.'/auth.php';
