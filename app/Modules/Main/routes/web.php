<?php

use App\Modules\Main\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Opcodes\LogViewer\Http\Controllers\IndexController;

Route::get('terms-conditions', function () {
    return view("Main::pages.terms_conditions.page");
})->name('terms-conditions');


// log-viewer 
Route::get('/log-viewer', [IndexController::class, '__invoke'])->middleware('can:log-viewer');

// all main module routes
Route::group([
    'module'     => 'Main',
    'prefix'     => 'dashboard',
    'middleware' => ['web', 'auth'],
    'as'         => 'dashboard.'
], function () {

    // dashboard
    Route::get('/', 'DashboardController@index')->name('home');
});
