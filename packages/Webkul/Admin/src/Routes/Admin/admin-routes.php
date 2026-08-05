<?php

use Illuminate\Support\Facades\Route;
use Webkul\Admin\Http\Controllers\AdminController;

/**
 * Admins CRUD routes.
 */
Route::controller(AdminController::class)->prefix('admins')->group(function () {
    Route::get('', 'index')->name('admin.admins.index');

    Route::get('create', 'create')->name('admin.admins.create');

    Route::post('create', 'store')->name('admin.admins.store');

    Route::get('edit/{admin}', 'edit')->name('admin.admins.edit');

    Route::put('edit/{admin}', 'update')->name('admin.admins.update');

    Route::delete('{admin}', 'destroy')->name('admin.admins.destroy');
});
