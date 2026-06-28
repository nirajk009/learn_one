<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index'])->name('student.index');
Route::get('/get/{id}', [StudentController::class, 'get_data'])->name('student.getdata');



Route::post('/save', [StudentController::class, 'save']);
Route::post('/update', [StudentController::class, 'update']);

Route::post('/delete-student', [StudentController::class, 'delete']);

