<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Rutas login y register
Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

//Si se cambia la ruta del get, cambiarla tambien en App\Providers\RouteServiceProvider, en la linea -> public const HOME = '/inicio'
Route::get('/inicio', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
