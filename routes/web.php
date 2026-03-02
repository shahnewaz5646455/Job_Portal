<?php

use Illuminate\Support\Facades\Route;


Route::get('/', [App\Http\Controllers\FrontendController::class, 'home'])->name('home');

Route::get('/admin', [App\Http\Controllers\BackendController::class, 'adminHome'])->name('admin.home');    
Route::get('/admin/add-job', [App\Http\Controllers\BackendController::class, 'addJob'])->name('admin.addJob');    


Route::post('/admin/store-job', [App\Http\Controllers\BackendController::class, 'store'])->name('jobs.store');
Route::get('/admin/all-jobs', [App\Http\Controllers\BackendController::class, 'allJobs'])->name('jobs.all');
Route::put('/admin/update-job/{id}', [App\Http\Controllers\BackendController::class, 'updateJob'])->name('jobs.update');