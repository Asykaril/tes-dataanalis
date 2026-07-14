<?php

use App\Http\Controllers\DatasetController;

Route::middleware(['auth'])->group(function () {

    Route::get('/dataset', [DatasetController::class,'index'])->name('dataset.index');

    Route::get('/dataset/upload', [DatasetController::class,'create'])->name('dataset.create');

    Route::post('/dataset/upload', [DatasetController::class,'store'])->name('dataset.store');

});