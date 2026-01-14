<?php

use Illuminate\Support\Facades\Route;
use App\Modules\UserManagement\Http\Controllers\UserController;
use App\Modules\UserManagement\Http\Controllers\RoleController;
use App\Modules\UserManagement\Http\Controllers\UserSessionController;

Route::group([
    'module'     => 'UserManagement',
    'prefix'     => 'dashboard',
    'middleware' => ['web', 'auth'],
    'as'         => 'dashboard.'
], function () {

    /* 
    * USERS  
    * ----------------------------------------------------- */
    Route::get('user', [UserController::class, 'index'])
        ->middleware("can:user-list")
        ->name('user');
    Route::get('user/export', [UserController::class, 'export'])
        ->middleware("can:user-list")
        ->name('user.export');
    Route::get('user/sample', [UserController::class, 'sample'])
        ->middleware("can:user-create")
        ->name('user.sample');
    Route::post('user/import', [UserController::class, 'import'])
        ->middleware("can:user-create")
        ->name('user.import');
    Route::get('user/create', [UserController::class, 'create'])
        ->middleware("can:user-create")
        ->name('user.create');
    Route::post('user/store', [UserController::class, 'store'])
        ->middleware("can:user-create")
        ->name('user.store');
    Route::get('user/{id}/edit', [UserController::class, 'edit'])
        ->middleware("can:user-update")
        ->name('user.edit');
    Route::put('user/{id}/update', [UserController::class, 'update'])
        ->middleware("can:user-update")
        ->name('user.update');
    Route::get('user/{id}/pretend', [UserController::class, 'pretendLogin'])
        ->middleware("can:user-pretend-login")
        ->name('user.pretend-login');
    Route::get('user/remove-pretend', [UserController::class, 'removePretend'])
        ->name('user.remove-pretend');
    Route::get('user/{id}/reset-password', [UserController::class, 'resetPassword'])
        ->middleware("can:user-reset-password")
        ->name('user.reset-password');
    Route::post('user/{id}/reset-password', [UserController::class, 'restPasswordUpdate'])
        ->middleware("can:user-reset-password")
        ->name('user.reset-password.update');
    Route::get('user/{id}/delete', [UserController::class, 'delete'])
        ->middleware("can:user-delete")
        ->name('user.delete');

    // profile
    Route::get('user/profile', [UserController::class, 'profile'])
        ->name('user.profile');
    Route::get('user/profile-edit', [UserController::class, 'profileEdit'])
        ->middleware("can:user-profile-edit")
        ->name('user.profile.edit');
    Route::put('user/{id}/profile-update', [UserController::class, 'profileUpdate'])
        ->middleware("can:user-profile-edit")
        ->name('user.profile.update');
    Route::get('user/profile/change-password', [UserController::class, 'changePassword'])
        ->name('user.profile.change-password');
    Route::post('user/profile/password-update', [UserController::class, 'passwordUpdate'])
        ->name('user.profile.password-update');

    // user login session
    Route::get('user/session', [UserSessionController::class, 'index'])
        ->middleware('can:user-session')
        ->name('user.session');

    /* 
    * ROLES  
    * ----------------------------------------------------- */
    // modules
    Route::get('role/module', [RoleController::class, 'module'])
        ->middleware("can:module-list")
        ->name('role.module');
    Route::get('role/module/create', [RoleController::class, 'createModule'])
        ->middleware("can:module-create")
        ->name('role.module.create');
    Route::post('role/module', [RoleController::class, 'storeModule'])
        ->middleware("can:module-create")
        ->name('role.module.store');
    Route::get('role/module/{id}/edit', [RoleController::class, 'editModule'])
        ->middleware("can:module-update")
        ->name('role.module.edit');
    Route::put('role/module/{id}', [RoleController::class, 'updateModule'])
        ->middleware("can:module-update")
        ->name('role.module.update');

    // permissions
    Route::get('role/permission', [RoleController::class, 'permission'])
        ->middleware("can:permission-list")
        ->name('role.permission');
    Route::get('role/permission/export', [RoleController::class, 'exportPermission'])
        ->middleware("can:permission-list")
        ->name('role.permission.export');
    Route::get('role/permission/sample', [RoleController::class, 'samplePermission'])
        ->middleware("can:permission-create")
        ->name('role.permission.sample');
    Route::post('role/permission/import', [RoleController::class, 'importPermission'])
        ->middleware("can:permission-create")
        ->name('role.permission.import');
    Route::get('role/permission/create', [RoleController::class, 'createPermission'])
        ->middleware("can:permission-create")
        ->name('role.permission.create');
    Route::post('role/permission', [RoleController::class, 'storePermission'])
        ->middleware("can:permission-create")
        ->name('role.permission.store');
    Route::get('role/permission/{id}/edit', [RoleController::class, 'editPermission'])
        ->middleware("can:permission-update")
        ->name('role.permission.edit');
    Route::put('role/permission/{id}', [RoleController::class, 'updatePermission'])
        ->middleware("can:permission-update")
        ->name('role.permission.update');

    // role
    Route::get('role', [RoleController::class, 'role'])
        ->middleware("can:role-list")
        ->name('role');
    Route::get('role/has-permission/create', [RoleController::class, 'createRole'])
        ->middleware("can:role-create")
        ->name('role.has-permission.create');
    Route::post('role/has-permission', [RoleController::class, 'storeRole'])
        ->middleware("can:role-create")
        ->name('role.has-permission.store');
    Route::get('role/has-permission/{id}/edit', [RoleController::class, 'editRole'])
        ->middleware("can:role-update")
        ->name('role.has-permission.edit');
    Route::put('role/has-permission', [RoleController::class, 'updateRole'])
        ->middleware("can:role-update")
        ->name('role.has-permission.update');
});
