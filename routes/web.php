<?php

use Contensio\Plugins\CodeInjection\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'contensio.admin'])
    ->prefix('account/settings')
    ->group(function () {
        Route::get('code-injection',  [SettingsController::class, 'edit'])  ->name('contensio-code-injection.settings');
        Route::post('code-injection', [SettingsController::class, 'update'])->name('contensio-code-injection.settings.update');
    });
