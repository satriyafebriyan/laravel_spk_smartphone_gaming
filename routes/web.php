<?php

use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpkController::class, 'index'])->name('spk.index');

Route::prefix('api')->group(function () {
    Route::get('/state', [SpkController::class, 'state'])->name('spk.state');
    Route::post('/smartphones', [SpkController::class, 'storeSmartphone'])->name('spk.smartphones.store');
    Route::delete('/smartphones/{smartphone}', [SpkController::class, 'destroySmartphone'])->name('spk.smartphones.destroy');
    Route::post('/dataset/demo', [SpkController::class, 'loadDemo'])->name('spk.dataset.demo');
    Route::post('/dataset/import', [SpkController::class, 'importDataset'])->name('spk.dataset.import');
    Route::post('/ahp/update', [SpkController::class, 'updateAhp'])->name('spk.ahp.update');
    Route::post('/ahp/reset', [SpkController::class, 'resetAhp'])->name('spk.ahp.reset');
    Route::post('/sensitivity/monte-carlo', [SpkController::class, 'runMonteCarlo'])->name('spk.sensitivity.montecarlo');
});

Route::prefix('export')->group(function () {
    Route::get('/template', [SpkController::class, 'exportTemplate'])->name('spk.export.template');
    Route::get('/dataset', [SpkController::class, 'exportDataset'])->name('spk.export.dataset');
    Route::get('/results', [SpkController::class, 'exportResults'])->name('spk.export.results');
});
