<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\LocaleController;


Route::get('/tanuki', function () {
    return view('tanuki');
});
// Route untuk setiap game
Route::get('/ml_topup', [TopUpController::class, 'mobileLegends'])->name('ml_topup');
Route::get('/hsr_topup', [TopUpController::class, 'honkaiStarRail'])->name('hsr_topup');
Route::get('/genshin_topup', [TopUpController::class, 'genshinImpact'])->name('genshin_topup');
Route::get('/freefire_topup', [TopUpController::class, 'freeFire'])->name('freefire_topup');
Route::get('/login', [TopUpController::class, 'login'])->name('login');
Route::get('/tanuki', [TopUpController::class, 'tanuki'])->name('tanuki');
Route::get('/locale/{locale}', [LocaleController::class, 'set_locale'])->name('set_locale');

