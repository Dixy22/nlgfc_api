<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\DocumentCategoryController;
use App\Http\Controllers\Api\ExecutiveManagementController;
use App\Http\Controllers\Api\BoardOfDirectorController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectStatusController;
use App\Http\Controllers\Api\FundingTypeController;
use App\Http\Controllers\Api\VacancyController;
use App\Http\Controllers\Api\LocalAuthorityController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\DivisionController;
use App\Http\Controllers\Api\LANewsController;
use App\Http\Controllers\Api\LAReportController;
use App\Http\Controllers\Api\LAProjectsStatController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\ProcurementNoticeController;
use App\Http\Controllers\Api\ServiceProviderController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\NewsletterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API Routes (NO authentication required)
// These endpoints are for public website consumption and should remain accessible without authentication
// Pages
Route::get('/pages/{slug}', [PageController::class, 'show']);

// Contact Form
Route::post('/contact/submit', [ContactController::class, 'submit']);

// Newsletter Subscription
Route::post('/subscribe', [NewsletterController::class, 'subscribe']);

// Categories
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// Posts
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{post}', [PostController::class, 'show']);
Route::get('/posts/latest/{count?}', [PostController::class, 'latest'])->where('count', '[0-9]+');

// Documents
Route::get('/documents', [DocumentController::class, 'index']);
Route::get('/documents/{document}', [DocumentController::class, 'show']);

// Document Categories
Route::get('/document-categories', [DocumentCategoryController::class, 'index']);
Route::get('/document-categories/{documentCategory}', [DocumentCategoryController::class, 'show']);

// Executive Management
Route::get('/executive-management', [ExecutiveManagementController::class, 'index']);
Route::get('/executive-management/{executiveManagement}', [ExecutiveManagementController::class, 'show']);

// Board of Directors
Route::get('/board-of-directors', [BoardOfDirectorController::class, 'index']);
Route::get('/board-of-directors/{boardOfDirector}', [BoardOfDirectorController::class, 'show']);

// Partners
Route::get('/partners', [PartnerController::class, 'index']);
Route::get('/partners/{partner}', [PartnerController::class, 'show']);

// Projects
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{project}', [ProjectController::class, 'show']);

// Project Statuses
Route::get('/project-statuses', [ProjectStatusController::class, 'index']);
Route::get('/project-statuses/{projectStatus}', [ProjectStatusController::class, 'show']);

// Funding Types
Route::get('/funding-types', [FundingTypeController::class, 'index']);
Route::get('/funding-types/{fundingType}', [FundingTypeController::class, 'show']);

// Vacancies
Route::get('/vacancies', [VacancyController::class, 'index']);
Route::get('/vacancies/{vacancy}', [VacancyController::class, 'show']);

// Local Authorities
Route::get('/local-authorities', [LocalAuthorityController::class, 'index']);
Route::get('/local-authorities/{localAuthority}', [LocalAuthorityController::class, 'show']);

// Departments
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/departments/{department}', [DepartmentController::class, 'show']);

// Divisions
Route::get('/divisions', [DivisionController::class, 'index']);
Route::get('/divisions/{division}', [DivisionController::class, 'show']);

// LA News
Route::get('/la-news', [LANewsController::class, 'index']);
Route::get('/la-news/{lANews}', [LANewsController::class, 'show']);

// LA Reports
Route::get('/la-reports', [LAReportController::class, 'index']);
Route::get('/la-reports/{lAReport}', [LAReportController::class, 'show']);

// LA Projects Stats
Route::get('/la-projects-stats', [LAProjectsStatController::class, 'index']);
Route::get('/la-projects-stats/{lAProjectsStat}', [LAProjectsStatController::class, 'show']);

// Videos
Route::get('/videos', [VideoController::class, 'index']);
Route::get('/videos/{video}', [VideoController::class, 'show']);

// Procurement Notices
Route::get('/procurement-notices', [ProcurementNoticeController::class, 'index']);
Route::get('/procurement-notices/{procurementNotice}', [ProcurementNoticeController::class, 'show']);

// Service Providers
Route::get('/service-providers', [ServiceProviderController::class, 'index']);
Route::get('/service-providers/{serviceProvider}', [ServiceProviderController::class, 'show']);

// Protected API Routes (require authentication)
// NOTE: These are commented out because all current endpoints are for public website consumption
// If you need admin/authenticated endpoints for CRUD operations, uncomment the section below
// Route::middleware('auth:sanctum')->group(function () {
//     // CRUD operations for authenticated users (admin panel operations)
//     Route::apiResource('/documents', DocumentController::class)->except(['index', 'show']);
//     Route::apiResource('/executive-management', ExecutiveManagementController::class)->except(['index', 'show']);
//     Route::apiResource('/board-of-directors', BoardOfDirectorController::class)->except(['index', 'show']);
//     Route::apiResource('/partners', PartnerController::class)->except(['index', 'show']);
//     Route::apiResource('/projects', ProjectController::class)->except(['index', 'show']);
//     Route::apiResource('/vacancies', VacancyController::class)->except(['index', 'show']);
//     Route::apiResource('/local-authorities', LocalAuthorityController::class)->except(['index', 'show']);
//     Route::apiResource('/departments', DepartmentController::class)->except(['index', 'show']);
//     Route::apiResource('/divisions', DivisionController::class)->except(['index', 'show']);
//     Route::apiResource('/la-news', LANewsController::class)->except(['index', 'show']);
//     Route::apiResource('/la-reports', LAReportController::class)->except(['index', 'show']);
//     Route::apiResource('/la-projects-stats', LAProjectsStatController::class)->except(['index', 'show']);
//     Route::apiResource('/videos', VideoController::class)->except(['index', 'show']);
//     Route::apiResource('/procurement-notices', ProcurementNoticeController::class)->except(['index', 'show']);
//     Route::apiResource('/service-providers', ServiceProviderController::class)->except(['index', 'show']);
//     Route::apiResource('/document-categories', DocumentCategoryController::class)->except(['index', 'show']);
//     Route::apiResource('/project-statuses', ProjectStatusController::class)->except(['index', 'show']);
//     Route::apiResource('/funding-types', FundingTypeController::class)->except(['index', 'show']);
// });
