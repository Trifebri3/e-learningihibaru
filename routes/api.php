<?php

use App\Http\Controllers\Api\ComplaintApiController;
use App\Http\Middleware\EnsureLmsApiKey;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware([EnsureLmsApiKey::class])->group(function () {
    Route::get('/complaints', [ComplaintApiController::class, 'index']);
    Route::post('/complaints', [ComplaintApiController::class, 'store']);
    Route::get('/complaints/{id}', [ComplaintApiController::class, 'show']);
    Route::match(['put', 'patch'], '/complaints/{id}', [ComplaintApiController::class, 'update']);
    Route::post('/complaints/{id}/respond', [ComplaintApiController::class, 'respond']);
    Route::delete('/complaints/{id}', [ComplaintApiController::class, 'destroy']);
});
