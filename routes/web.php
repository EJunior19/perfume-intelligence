<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PerfumeDecisionController;
Route::get('/test', function () {
    return 'OK';
});

Route::get('/perfumes/decision', [PerfumeDecisionController::class, 'index']);
Route::post('/perfumes/orden-pdf', [PerfumeDecisionController::class, 'generarPdf']);
