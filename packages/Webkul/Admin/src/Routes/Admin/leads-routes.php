<?php

use Illuminate\Support\Facades\Route;
use Webkul\Admin\Http\Controllers\Lead\ActivityController;
use Webkul\Admin\Http\Controllers\Lead\EmailController;
use Webkul\Admin\Http\Controllers\Lead\LeadController;
use Webkul\Admin\Http\Controllers\Lead\QuoteController;
use Webkul\Admin\Http\Controllers\Lead\TagController;

Route::controller(LeadController::class)->prefix('leads')->group(function () {
    Route::get('', 'index')->name('admin.leads.index');

    Route::get('create', 'create')->name('admin.leads.create');

    Route::post('create', 'store')->name('admin.leads.store');

    Route::post('create-by-ai', 'createByAI')->name('admin.leads.create_by_ai');

    Route::get('view/{id}', 'view')->name('admin.leads.view');

    Route::get('edit/{id}', 'edit')->name('admin.leads.edit');

    Route::put('edit/{id}', 'update')->name('admin.leads.update');

    Route::put('attributes/edit/{id}', 'updateAttributes')->name('admin.leads.attributes.update');

    Route::put('stage/edit/{id}', 'updateStage')->name('admin.leads.stage.update');

    Route::get('search', 'search')->name('admin.leads.search');

    // Student Portal CRUD Routes (before generic {id} routes to avoid conflicts)
    Route::post('{id}/student/update', [LeadController::class, 'updateStudent'])->name('admin.leads.student.update');
    Route::post('{id}/student/create', [LeadController::class, 'createStudent'])->name('admin.leads.student.create');
    Route::delete('{id}/student/delete', [LeadController::class, 'deleteStudent'])->name('admin.leads.student.delete');
    Route::post('{id}/student/application/update', [LeadController::class, 'updateStudentApplication'])->name('admin.leads.student.application.update');
    Route::post('{id}/student/documents/upload', [LeadController::class, 'uploadStudentDocument'])->name('admin.leads.student.documents.upload');
    Route::delete('{leadId}/student/documents/{docId}/delete', [LeadController::class, 'deleteStudentDocument'])->name('admin.leads.student.documents.delete');

    Route::delete('{id}', 'destroy')->name('admin.leads.delete');

    Route::post('mass-update', 'massUpdate')->name('admin.leads.mass_update');

    Route::post('mass-destroy', 'massDestroy')->name('admin.leads.mass_delete');

    Route::get('get/{pipeline_id?}', 'get')->name('admin.leads.get');

    Route::delete('product/{lead_id}', 'removeProduct')->name('admin.leads.product.remove');

    Route::put('product/{lead_id}', 'addProduct')->name('admin.leads.product.add');

    Route::get('kanban/look-up', [LeadController::class, 'kanbanLookup'])->name('admin.leads.kanban.look_up');

    Route::controller(ActivityController::class)->prefix('{id}/activities')->group(function () {
        Route::get('', 'index')->name('admin.leads.activities.index');
    });

    Route::controller(TagController::class)->prefix('{id}/tags')->group(function () {
        Route::post('', 'attach')->name('admin.leads.tags.attach');

        Route::delete('', 'detach')->name('admin.leads.tags.detach');
    });

    Route::controller(EmailController::class)->prefix('{id}/emails')->group(function () {
        Route::post('', 'store')->name('admin.leads.emails.store');

        Route::delete('', 'detach')->name('admin.leads.emails.detach');
    });

    Route::controller(QuoteController::class)->prefix('quotes')->group(function () {
        Route::post('{quote_id}/mail', 'mail')->name('admin.leads.quotes.mail');

        Route::delete('{quote_id?}', 'delete')->name('admin.leads.quotes.delete');
    });

    // Student Portal Document Proxy Routes
    Route::get('{leadId}/student-documents/{docId}/view', [LeadController::class, 'viewStudentDocument'])
        ->name('admin.leads.student-documents.view');

    Route::get('{leadId}/student-documents/{docId}/download', [LeadController::class, 'downloadStudentDocument'])
        ->name('admin.leads.student-documents.download');
});
