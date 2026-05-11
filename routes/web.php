<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/invoices');

Route::resource('clients', ClientController::class);
Route::resource('services', ServiceController::class);
Route::resource('templates', TemplateController::class);
Route::get('templates/{template}/preview', [TemplateController::class, 'preview'])->name('templates.preview');

Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
Route::resource('invoices', InvoiceController::class);
