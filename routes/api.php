<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{BlocksController, PageController, UploadController};
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');





Route::get('/blocks/types', [BlocksController::class, 'index']);
Route::get('/pages/{slug}', [PageController::class, 'showPublic']);

// Pages (admin, no auth for now)
Route::get('/admin/pages', [PageController::class, 'index']);           // list pages
Route::post('/admin/pages', [PageController::class, 'store']);          // create page
Route::delete('/admin/pages/{slug}', [PageController::class, 'destroy']); // delete page

Route::get('/admin/pages/{slug}/draft', [PageController::class, 'getOrCreateDraft']);
Route::put('/admin/pages/{slug}/draft', [PageController::class, 'saveDraft']);
Route::post('/admin/pages/{slug}/publish', [PageController::class, 'publish']);

// Block CRUD (operate on the DRAFT version)
Route::post('/admin/pages/{slug}/draft/blocks', [PageController::class, 'blockCreate']);
Route::put('/admin/pages/{slug}/draft/blocks/{blockId}', [PageController::class, 'blockUpdate']);
Route::post('/admin/pages/{slug}/draft/blocks/{blockId}/move', [PageController::class, 'blockMove']);
Route::post('/admin/pages/{slug}/draft/blocks/{blockId}/duplicate', [PageController::class, 'blockDuplicate']);
Route::delete('/admin/pages/{slug}/draft/blocks/{blockId}', [PageController::class, 'blockDelete']);

Route::post('/uploads/image', [UploadController::class, 'store']);
