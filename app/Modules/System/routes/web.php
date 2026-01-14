<?php

use Illuminate\Support\Facades\Route;
use App\Modules\System\Http\Controllers\ActivityLogController;
use App\Modules\System\Http\Controllers\CacheController;
use App\Modules\System\Http\Controllers\BackupController;
use App\Modules\System\Http\Controllers\SystemHealthController;
use App\Modules\System\Http\Controllers\UserWhiteListedIpController;

Route::group([
    'module'     => 'System',
    'prefix'     => 'dashboard',
    'middleware' => ['web', 'auth'],
    'as'         => 'dashboard.'
], function () {

    // Activity Log
    Route::get('activity-log', [ActivityLogController::class, 'index'])
        ->middleware("can:activity-log")
        ->name('log.activity-log');

    /* 
    * CACHE MANAGEMENT  
    * ----------------------------------------------------- */
    Route::get('cache', [CacheController::class, 'index'])
        ->middleware("can:cache-management")
        ->name('cache');
    Route::post('cache/clear', [CacheController::class, 'clearCache'])
        ->middleware("can:cache-management")
        ->name('cache.clear');
    Route::post('cache/recache', [CacheController::class, 'recache'])
        ->middleware("can:cache-management")
        ->name('cache.recache');
    Route::post('cache/optimize', [CacheController::class, 'optimize'])
        ->middleware("can:cache-management")
        ->name('cache.optimize');
    Route::post('cache/clear-optimize', [CacheController::class, 'clearOptimize'])
        ->middleware("can:cache-management")
        ->name('cache.clear-optimize');

    /* 
    * BACKUP SYSTEM  
    * ----------------------------------------------------- */
    Route::get('backup', [BackupController::class, 'index'])
        ->middleware("can:backup-management")
        ->name('backup');
    Route::post('backup/create', [BackupController::class, 'create'])
        ->middleware("can:backup-management")
        ->name('backup.create');
    Route::get('backup/download/{fileName}', [BackupController::class, 'download'])
        ->middleware("can:backup-management")
        ->name('backup.download');
    Route::delete('backup/delete/{fileName}', [BackupController::class, 'delete'])
        ->middleware("can:backup-management")
        ->name('backup.delete');
    Route::post('backup/clean', [BackupController::class, 'clean'])
        ->middleware("can:backup-management")
        ->name('backup.clean');

    // Backup Schedule Settings (Uses Settings Module Controller)
    Route::get('backup/schedule', [\App\Modules\Settings\Http\Controllers\ScheduleSettingController::class, 'index'])
        ->middleware("can:backup-management")
        ->name('backup.schedule');
    Route::put('backup/schedule', [\App\Modules\Settings\Http\Controllers\ScheduleSettingController::class, 'update'])
        ->middleware("can:backup-management")
        ->name('backup.schedule.update');

    // System Health
    Route::get('system-health', [SystemHealthController::class, 'index'])
        ->middleware("can:system-health")
        ->name('system-health');

    // User Whitelisted IP
    Route::resource('user-whitelisted-ip', UserWhiteListedIpController::class);
});
