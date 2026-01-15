<?php

use Illuminate\Support\Facades\Route;
use Modules\Acl\Http\Controllers\AclController;
use Modules\Acl\Http\Controllers\UserController;
use Modules\Acl\Http\Controllers\RoleController;
use Modules\Acl\Http\Controllers\PermissionController;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
});
