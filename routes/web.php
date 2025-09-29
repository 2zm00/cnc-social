<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialLoginController;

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
    return view('welcome');
});

Route::get('/login/{provider}', [SocialLoginController::class, 'redirect'])->name('social.redirect');
Route::get('/login/{provider}/callback', [SocialLoginController::class, 'callback'])->name('social.callback');
Route::view('/login', 'auth.login')->name('login');
