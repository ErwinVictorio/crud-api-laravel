<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\NoteController;
use App\Http\Controllers\AuthController;




Route::middleware(['auth:sanctum'])->group(function(){
    Route::apiResource('/notes',NoteController::class)->middleware('auth:sanctum');
});




// for auth routes
Route::post('/register',[AuthController::class,'register']); 
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');