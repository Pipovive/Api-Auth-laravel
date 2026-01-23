<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return response()->json(['ok' => true] );
});

Route::post('/register', [AuthController::class, 'register'])->name('/register');

Route::post('/login', [AuthController::class,'login'])->name('/login');

Route::middleware('auth:sanctum')->get('/me', function (Request $request){
    return $request->user();
});
