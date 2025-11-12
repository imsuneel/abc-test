<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    Route::post('/items', [ItemController::class, 'store']);
    Route::post('/contacts', [ContactController::class, 'store']); 

    Route::post('/invoices', [InvoiceController::class, 'store']); 
});
