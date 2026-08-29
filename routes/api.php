<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\WidgetController;
use App\Http\Controllers\ReviewController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->get('/me', function (Request $request) { return $request->user(); });
Route::middleware('auth:sanctum')->group(function (){
    Route::get('/reviews', [\App\Http\Controllers\Api\ReviewController::class, 'index']);
    Route::apiResource('sites', SiteController::class);
    Route::get('/sites/{site}/reviews', [SiteController::class, 'reviews']);
    Route::patch("/reviews/{review}", [ReviewController::class, 'update']);
});

Route::middleware('throttle:10,1')->group(function () {
    Route::get('/widget/{publicKey}/reviews', [WidgetController::class, 'reviews']);
    Route::post('/widget/{publicKey}/reviews', [WidgetController::class, 'store']);
});
