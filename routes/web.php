<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormController;



// Route::post('/formA', [FormController::class, 'simpan'])->name('simpan.formA');
// Route::get('/formB', [FormController::class, 'formB'])->name('formB'); 


Route::get('/form', [FormController::class, 'create']);
Route::post('/store', [FormController::class, 'store']);
Route::get('/formB', [FormController::class, 'FormB']);
Route::post('/saveCheckboxData', [FormController::class, 'saveCheckboxData']);
Route::get('/formC', [FormController::class, 'FormC']);
Route::post('/submit', [FormController::class, 'submit']);
// Route::get('/formB', [FormController::class, 'create']);
// Route::post('/form/store', [FormController::class, 'store']);
