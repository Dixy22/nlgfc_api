<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\ExecutiveManagementController;
use App\Http\Controllers\Api\BoardOfDirectorController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\VacancyController;
use App\Http\Controllers\Api\LocalAuthorityController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::get('/pages/{slug}', [PageController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{post}', [PostController::class, 'show']);

Route::apiResource('/documents', DocumentController::class);

Route::apiResource('/executive-management', ExecutiveManagementController::class);

Route::apiResource('/board-of-directors', BoardOfDirectorController::class);

Route::apiResource('/partners', PartnerController::class);

Route::apiResource('/projects', ProjectController::class);

Route::apiResource('/vacancies', VacancyController::class);

Route::apiResource('/local-authorities', LocalAuthorityController::class);
