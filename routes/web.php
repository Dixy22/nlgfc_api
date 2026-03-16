<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NewsletterController;

// Redirect root to admin login
// Route::get('/', function () {
//     return redirect('/admin/login');
// });

// Admin Newsletter Routes
// Route::prefix('admin')->middleware(['auth'])->group(function () {

//     Route::get('newsletters', [NewsletterController::class, 'index'])
//         ->name('admin.newsletters.index');

//     Route::post('newsletters', [NewsletterController::class, 'store'])
//         ->name('admin.newsletters.store');

//     Route::post('newsletters/send/{id}', [NewsletterController::class, 'send'])
//         ->name('admin.newsletters.send');

// });