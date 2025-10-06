<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post("/register",[AuthController::class,'register']);
Route::post("/login",[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/foods',[FoodsController::class,'store']);
    Route::post("/foods/{id}",[FoodsController::class,'update']);
    Route::delete("/foods/{id}",[FoodsController::class,"destroy"]);
    Route::post("/logout",[AuthController::class,'logout']);        
});
Route::get("/foods",[FoodsController::class,"index"]);