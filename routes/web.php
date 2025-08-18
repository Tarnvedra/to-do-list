<?php

use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('layouts.layout');
});

Route::get('/tasks', [TasksController::class, 'index'])->name('tasks.index');
Route::post('/task/create', [TasksController::class, 'store'])->name('tasks.create');
Route::patch('/task/{task}/update', [TasksController::class, 'markAsCompleted'])->name('tasks.update');
Route::delete('/task/{task}/delete', [TasksController::class, 'destroy'])->name('tasks.delete');
