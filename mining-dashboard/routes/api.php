// routes/api.php
<?php

use App\Http\Controllers\AIPredictionController;
use Illuminate\Support\Facades\Route;

Route::prefix('ai')->group(function () {
    Route::get('/health', [AIPredictionController::class, 'health']);
    Route::post('/predict', [AIPredictionController::class, 'predict']);
    Route::post('/batch-predict', [AIPredictionController::class, 'batchPredict']);
    Route::post('/retrain', [AIPredictionController::class, 'retrain']);
});