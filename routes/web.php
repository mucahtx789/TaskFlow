<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
// Ana sayfa
Route::get('/', function () {
    return redirect()->route('projects.index');
});

// Giriş yapmamış kullanıcılar
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Giriş yapmış kullanıcılar
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
        ->name('projects.edit');

    Route::put('/projects/{project}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');
    
    // Görev işlemleri
Route::get('/projects/{project}/tasks', [TaskController::class, 'index'])
    ->name('tasks.index');

Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

Route::put('/projects/{project}/tasks/{task}', [TaskController::class, 'update'])
    ->name('tasks.update');

Route::delete('/projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('tasks.destroy');
});