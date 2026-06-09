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
 
Route::get('/saludarc',[SaludosController::class,'Saludo']);
Route::get('/multiplicacion/{num1}/{num2}',[OperacionesController::class,'multiplicacion']);
Route::get('/division/{num1}/{num2}',[OperacionesController::class,'division']);
Route::get('/cuadratica/{a}/{b}/{c}',[OperacionesController::class,'cuadratica']);
Route::get('/areaTriangulo/{base}/{altura}',[OperacionesController::class,'areaTriangulo']);
Route::get('/areaCirculo/{radio}',[OperacionesController::class,'areaCirculo']);
Route::get('/factorial/{numero}',[OperacionesController::class,'factorial']);
Route::get('/esPrimo/{numero}',[OperacionesController::class,'esPrimo']);
Route::get('/sonAmigos/{num1}/{num2}',[OperacionesController::class,'sonAmigos']);