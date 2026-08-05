<?php

use Illuminate\Support\Facades\Route;
use Webkul\Admin\Http\Controllers\CounselorController;

/**
 * Counselors CRUD routes.
 */
Route::controller(CounselorController::class)->prefix('counselors')->group(function () {
    Route::get('', 'index')->name('admin.counselors.index');

    Route::get('create', 'create')->name('admin.counselors.create');

    Route::post('create', 'store')->name('admin.counselors.store');

    Route::get('edit/{counselor}', 'edit')->name('admin.counselors.edit');

    Route::put('edit/{counselor}', 'update')->name('admin.counselors.update');

    Route::delete('{counselor}', 'destroy')->name('admin.counselors.destroy');

    Route::get('list', 'getCounselors')->name('admin.counselors.list');
});
