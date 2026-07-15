<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CreateCompanyController;
use Illuminate\Support\Facades\Route;



Route::get('/',[CompanyController::class,'show'])->name('list-company');

Route::get('/create', [CreateCompanyController::class, 'create'])->name('create-company');
Route::post('/create',[CreateCompanyController::class,'store'])->name('company-store');
Route::delete('/{id}',[CompanyController::class,'destroy'])->name('company-destroy');
