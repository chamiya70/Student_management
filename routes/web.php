<?php

use App\Http\Controllers\Admincontroller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', [Admincontroller::class, 'dashboard'])->name('admin.dashboard');
Route::get('about',[Admincontroller::class,'about'])->name('admin.about');
use App\Http\Controllers\StudentController;

Route::get('/student_form', [StudentController::class, 'Student'])
    ->name('student.form');

Route::post('/students/store', [StudentController::class, 'store'])
    ->name('students.store');

