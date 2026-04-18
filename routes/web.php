<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CalculatorController::class, 'index'])->name('home');
Route::post('/calculate', [CalculatorController::class, 'calculate'])->name('calculate');
Route::post('/send', [CalculatorController::class, 'send'])->name('send');

Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin');
Route::post('/admin/save', [AdminController::class, 'saveCalculator'])->name('admin.save');
Route::post('/admin/delete', [AdminController::class, 'deleteCalculator'])->name('admin.delete');
Route::get('/admin/export', [AdminController::class, 'exportResults'])->name('admin.export');
