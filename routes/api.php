<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource('provinces', \App\Http\Controllers\Api\ProvinceController::class);
Route::apiResource('cities', \App\Http\Controllers\Api\CityController::class);
Route::get('provinces/{province}/cities', [\App\Http\Controllers\Api\CityController::class, 'byProvince']);
Route::apiResource('districts', \App\Http\Controllers\Api\DistrictController::class);
Route::get('cities/{city}/districts', [\App\Http\Controllers\Api\DistrictController::class, 'byCity']);