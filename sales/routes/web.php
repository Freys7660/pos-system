<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'main']);

Route::get('/cells', [AdminController::class, 'cells'])->name('cells');
Route::get('/case', [AdminController::class, 'case'])->name('case');
Route::get('/compaign', [AdminController::class, 'compaign'])->name('compaign');
Route::get('/documents', [AdminController::class, 'documents'])->name('documents');
Route::get('/forecast', [AdminController::class, 'forecast'])->name('forecast');
Route::get('/invoice', [AdminController::class, 'invoice'])->name('invoice');
Route::get('/meeting', [AdminController::class, 'meeting'])->name('meeting');
Route::get('/pricebook', [AdminController::class, 'pricebook'])->name('pricebook');
Route::get('/products', [AdminController::class, 'products'])->name('products');
Route::get('/projects', [AdminController::class, 'projects'])->name('projects');
Route::get('/purchaseorder', [AdminController::class, 'purchaseorder'])->name('purchaseorder');
Route::get('/quotes', [AdminController::class, 'quotes'])->name('quotes');
Route::get('/sales', [AdminController::class, 'sales'])->name('sales');
Route::get('/salesorder', [AdminController::class, 'salesorder'])->name('salesorder');
Route::get('/services', [AdminController::class, 'services'])->name('services');
Route::get('/social', [AdminController::class, 'social'])->name('social');
Route::get('/solutions', [AdminController::class, 'solutions'])->name('solutions');
Route::get('/task', [AdminController::class, 'task'])->name('task');
Route::get('/vendors', [AdminController::class, 'vendors'])->name('vendors');
Route::get('/visits', [AdminController::class, 'visits'])->name('visits');
Route::get('/selesinbox', [AdminController::class, 'salesinbox'])->name('salesinbox');



Route::get('/tasks', [AdminController::class, 'index']);
Route::post('/tasks', [AdminController::class, 'store']);
Route::put('/tasks/{task}', [AdminController::class, 'update']);
Route::delete('/tasks/{task}', [AdminController::class, 'destroy']);





