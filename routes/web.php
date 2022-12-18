<?php

use App\Http\Controllers\HabitsFormController;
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

//Vista dashboard
Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'habits.filled'])->name('dashboard');

//Vista formulario habitos
Route::middleware(['auth'])->group(function () {
    // Route::get('/form', function () {
    //     return redirect()->route('habitsForm');
    // });
    Route::get('/form/frecuencia-de-consumo', [HabitsFormController::class, 'create'])->name('habitsForm');
    Route::post('/form/frecuencia-de-consumo', [HabitsFormController::class, 'store'])->name('habitsForm.store');
});

require __DIR__ . '/auth.php';
