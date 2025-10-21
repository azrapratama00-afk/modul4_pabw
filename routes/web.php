<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TarsController;
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/tentangkami', function () {
    return view('Tars.tentangkami');
});