<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\RestController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\KarbarController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/rest/{id}/show',[RestController::class,'show']);
Route::post('/rest/post',[RestController::class,'store']);
Route::put('/rest/{id}/update', [RestController::class, 'update']);
Route::delete('/rest/{id}/delete', [RestController::class, 'destroy']);
//---------------------------------------------------------------------------------------
Route::get('/orders', [OrderController::class, 'index']);
Route::get('/order/{id}/show',[OrderController::class,'show']);
Route::post('/order/post',[OrderController::class,'store']);
Route::put('/order/{id}/update', [OrderController::class, 'update']);
Route::delete('/order/{id}/delete', [OrderController::class, 'destroy']);
//---------------------------------------------------------------------------------------
Route::get('/karbar/{id}/show',[KarbarController::class,'show']);
Route::post('/karbar/post',[KarbarController::class,'store']);
Route::put('/karbar/{id}/update', [KarbarController::class, 'update']);
Route::delete('/karbar/{id}/delete', [KarbarController::class, 'destroy']);


//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});
