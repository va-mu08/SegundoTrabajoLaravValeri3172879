<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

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
 
Route::get('/frm_sumar', [OperacionesController::class, 'frm_sumar']);
Route::post('/sumar', [OperacionesController::class, 'sumar'])->name('sumar.store');


Route::get('/frm_restar',[OperacionesController::class,'frm_restar']);
Route::post('/restar',[OperacionesController::class,'restar'])->name('restar.store');

Route::get('/frm_multiplicar',[OperacionesController::class,'frm_multiplicar']);
Route::post('/multiplicar',[OperacionesController::class,'multiplicar'])->name('multiplicar.store');

Route::get('/frm_dividir',[OperacionesController::class,'frm_dividir']);
Route::post('/dividir',[OperacionesController::class,'dividir'])->name('dividir.store');

Route::get('/frm_cuadratica', [OperacionesController::class, 'frm_cuadratica']);
Route::post('/cuadratica', [OperacionesController::class, 'cuadratica'])->name('cuadratica.store');

Route::get('/frm_triangulo', [OperacionesController::class, 'frm_triangulo']);
Route::post('/triangulo', [OperacionesController::class, 'triangulo'])->name('triangulo.store');

Route::get('/frm_areaCirculo', [OperacionesController::class, 'frm_areaCirculo']);
Route::post('/areaCirculo', [OperacionesController::class, 'areaCirculo'])->name('area.circulo.store');


Route::get('/frm_factorial', [OperacionesController::class, 'frm_factorial']);
Route::post('/factorial', [OperacionesController::class, 'factorial'])->name('factorial.store');


Route::get('/frm_primo', [OperacionesController::class, 'frm_primo']);
Route::post('/primo', [OperacionesController::class, 'primo'])->name('primo.store');


Route::get('/frm_amigos', [OperacionesController::class, 'frm_amigos']);
Route::post('/amigos', [OperacionesController::class, 'amigos'])->name('amigos.store');



