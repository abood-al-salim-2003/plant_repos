<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\User\AuthController;
use App\Http\Controllers\Farm\FarmController;
use App\Http\Controllers\Task\TaskController;
use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\CropSale\CropSaleController;
use App\Http\Controllers\Equipment\EquipmentController;
use App\Http\Controllers\FinancialRecord\FinancialRecordController;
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



Route::middleware('auth:user')->prefix('inventory')->controller(InventoryController::class)->group(function () {
    Route::post('/add-inventory',  'store');
    Route::put('/edit-inventory/{id}', 'update');
    Route::get('/show-inventory', 'index');
    Route::get('/filter-inventory',  'filter');
    Route::delete('/delete-inventory/{id}','delete');

});



Route::middleware('auth:user')->prefix('cropsale')->controller(CropSaleController::class)->group(function () {
    Route::post('/add-crop-sales', 'store');
    Route::get('/filter-crop-sales', 'filter');
    Route::put('/update-crop-sales', 'update');
    Route::get('/show-all-crop-sales', 'index');
    Route::delete('delete-crop-sales/{id}', 'delete');

});



Route::middleware('auth:user')->prefix('equipment')->controller(EquipmentController::class)->group(function () {
        Route::post('/add-equipments', 'store');
        Route::put('/update-equipments/{id}', 'update');
        Route::get('/filter-equipments', 'filter');
        Route::get('/show-all-equipments', 'index');
        Route::delete('/delete-equipments/{id}', 'destroy');

});


Route::middleware('auth:user')->prefix('equipment')->controller(FinancialRecordController::class)->group(function () {
        Route::post('/add-financialrecord', 'store');
        Route::put('/update-financialrecord/{id}', 'update');
        Route::get('/filter-financialrecord', 'filter');
        Route::get('/show-all-financialrecord', 'index');
        Route::delete('/delete-financialrecord/{id}', 'destroy');

});

