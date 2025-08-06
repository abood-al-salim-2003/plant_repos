<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\User\AuthController;
use App\Http\Controllers\Farm\FarmController;
use App\Http\Controllers\Task\TaskController;

use Illuminate\Http\Request;

Route::middleware('auth:user')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('password/forgot-password/{broker}', 'forgotPassword')->middleware('guest:user');
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:user');
});



Route::middleware('auth:user')->prefix('farm')->controller(FarmController::class)->group(function () {
    Route::post('/add-farm', 'store');
    Route::post('/update-farm/{id}', 'update');
    Route::delete('/delete-farm/{id}', 'destroy');
    Route::get('/show-all-farm', 'index');
    Route::get('/filter-farm', 'filter');

});




Route::middleware('auth:user')->prefix('task')->controller(TaskController::class)->group(function () {
    Route::post('/add-task', 'store');
    Route::put('/update-task/{id}', 'update');
    Route::get('/show-all-tasks', 'index');
    Route::get('/filter-task',  'filter');
    Route::delete('/delete-task/{id}',  'delete');

});

