<?php

use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Controllers\Site\ServiceRequestController;
use Illuminate\Support\Facades\Route;

/*
| The public site. The admin area is in routes/admin.php.
| The limits named "forms" and "lookups" are set in AppServiceProvider.
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{newsItem}', [NewsController::class, 'open'])->name('news.open');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blogPost}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/contact-us', [ContactController::class, 'create'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->middleware('throttle:forms')->name('contact.store');

Route::get('/track', [ServiceRequestController::class, 'track'])->name('services.track');
Route::post('/track', [ServiceRequestController::class, 'lookUp'])->middleware('throttle:lookups')->name('services.lookup');

Route::middleware('signed')->group(function () {
    Route::get('/requests/{reference}', [ServiceRequestController::class, 'done'])->name('services.done');
    Route::get('/requests/{reference}/receipt', [ServiceRequestController::class, 'receipt'])->name('services.receipt');
});

Route::get('/services/{type}', [ServiceRequestController::class, 'create'])->name('services.create');
Route::post('/services/{type}', [ServiceRequestController::class, 'store'])->middleware('throttle:forms')->name('services.store');

Route::middleware('guest')->group(function () {
    Route::get('/sign-in', [SessionController::class, 'create'])->name('login');
    Route::post('/sign-in', [SessionController::class, 'store'])->middleware('throttle:lookups')->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:forms')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:forms')->name('password.update');
});

Route::post('/sign-out', [SessionController::class, 'destroy'])->middleware('auth')->name('logout');

// Addresses from the first version of the site.
Route::permanentRedirect('/home', '/');
Route::permanentRedirect('/morenews', '/news');
Route::permanentRedirect('/showallproject', '/projects');
Route::permanentRedirect('/cedula', '/services/cedula');
Route::permanentRedirect('/businesspermit', '/services/business-permit');
Route::permanentRedirect('/reportconcern', '/services/report-concern');
