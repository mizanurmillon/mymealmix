<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\UserController;
use App\Http\Controllers\Web\Backend\ProteinController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\HeroSctionController;
use App\Http\Controllers\Web\Backend\HowItWorksController;
use App\Http\Controllers\Web\Backend\FooterSectionController;
use App\Http\Controllers\Web\Backend\FeatureSectionController;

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

Route::controller(HeroSctionController::class)->group(function () {
    Route::get('/hero_section', 'index')->name('admin.hero_section.index');
    Route::post('/hero_section/update', 'update')->name('admin.hero_section.update');
});

Route::controller(HowItWorksController::class)->group(function () {
    Route::get('/how_it_works', 'index')->name('admin.how_it_works.index');
    Route::post('/how_it_works/update', 'update')->name('admin.how_it_works.update');

    Route::get('/works_step/edit/{id}', 'edit')->name('admin.works_step.edit');
    Route::post('/works_step/update/{id}', 'updateStep')->name('admin.works_step.update');
});


//FAQ Routes
Route::controller(FaqController::class)->group(function () {
    Route::get('/faqs', 'index')->name('admin.faqs.index');
    Route::get('/faqs/create', 'create')->name('admin.faqs.create');
    Route::post('/faqs/store', 'store')->name('admin.faqs.store');
    Route::get('/faqs/edit/{id}', 'edit')->name('admin.faqs.edit');
    Route::post('/faqs/update/{id}', 'update')->name('admin.faqs.update');
    Route::post('/faqs/status/{id}', 'status')->name('admin.faqs.status');
    Route::post('/faqs/destroy/{id}', 'destroy')->name('admin.faqs.destroy');
});

Route::controller(FeatureSectionController::class)->group(function () {
    Route::get('/feature_section', 'index')->name('admin.feature_section.index');
    Route::post('/feature_section/update', 'update')->name('admin.feature_section.update');
});

Route::controller(FooterSectionController::class)->group(function () {
    Route::get('/footer_section', 'index')->name('admin.footer_section.index');
    Route::post('/footer_section/update', 'update')->name('admin.footer_section.update');
});

Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index')->name('admin.users.index');
});