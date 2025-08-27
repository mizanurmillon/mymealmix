<?php

use App\Http\Controllers\Api\CmsController;
use App\Http\Controllers\Api\FaqsController;
use App\Http\Controllers\Api\SystemSettingController;
use Illuminate\Support\Facades\Route;


Route::controller(FaqsController::class)->prefix('faqs')->group(function () {
    // Get FAQs
    Route::get('/', 'getFaqs');
});

Route::controller(CmsController::class)->group(function () {
    Route::get('/landing-page', 'getLandingPageContent');
});

Route::controller(SystemSettingController::class)->group(function () {
    Route::get('/system-setting', 'getSystemSetting');
});