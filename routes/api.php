<?php

use App\Http\Controllers\Api\LaboApiController;
use Illuminate\Support\Facades\Route;

// Mini API REST JSON - Labomajara
Route::get('/patients', [LaboApiController::class, 'patients']);
Route::get('/patients/{id}', [LaboApiController::class, 'showPatient']);
Route::post('/patients', [LaboApiController::class, 'storePatient']);
Route::delete('/patients/{id}', [LaboApiController::class, 'deletePatient']);

Route::get('/analyses', [LaboApiController::class, 'analyses']);
Route::get('/demandes', [LaboApiController::class, 'demandes']);
Route::get('/factures', [LaboApiController::class, 'factures']);