<?php

use App\Http\Controllers\MediaLibraryPlusController;
use App\Http\Controllers\PhotoInterventionController;
use App\Http\Controllers\PhotoLaravelController;
use App\Http\Controllers\PhotoLaravelPremiumController;
use App\Http\Controllers\PhotoSpatieController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/intervention');

Route::get('/intervention', [PhotoInterventionController::class, 'index'])->name('intervention.index');
Route::post('/intervention', [PhotoInterventionController::class, 'store'])->name('intervention.store');

Route::get('/laravel', [PhotoLaravelController::class, 'index'])->name('laravel.index');
Route::post('/laravel', [PhotoLaravelController::class, 'store'])->name('laravel.store');

Route::get('/laravel-native-plus', [PhotoLaravelPremiumController::class, 'index'])->name('laravel-native-plus.index');
Route::post('/laravel-native-plus', [PhotoLaravelPremiumController::class, 'store'])->name('laravel-native-plus.store');

Route::get('/media-library', [PhotoSpatieController::class, 'index'])->name('media-library.index');
Route::post('/media-library', [PhotoSpatieController::class, 'store'])->name('media-library.store');

Route::get('/media-library-plus', [MediaLibraryPlusController::class, 'index'])->name('media-library-plus.index');
Route::post('/media-library-plus', [MediaLibraryPlusController::class, 'store'])->name('media-library-plus.store');
Route::delete('/media-library-plus/{gallery}/media/{media}', [MediaLibraryPlusController::class, 'destroy'])
    ->name('media-library-plus.destroy');
