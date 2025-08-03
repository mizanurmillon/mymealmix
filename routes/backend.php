<?php

use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\ProteinController;
use Illuminate\Support\Facades\Route;


Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::controller(ProteinController::class)->group(function () {
    Route::get('/protein', 'index')->name('admin.protein.index');
    Route::get('/protein/create', 'create')->name('admin.protein.create');
    Route::post('/protein/store', 'store')->name('admin.protein.store');
    Route::get('/protein/edit/{id}', 'edit')->name('admin.protein.edit');
    Route::post('/protein/update/{id}', 'update')->name('admin.protein.update');
    Route::post('/protein/status/{id}', 'status')->name('admin.protein.status');
    Route::delete('/protein/destroy/{id}', 'destroy')->name('admin.protein.destroy');
});
