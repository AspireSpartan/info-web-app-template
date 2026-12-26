<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

/*
| The admin area. bootstrap/app.php puts every route here behind the login,
| below /admin, with names that start with "admin.".
*/

Route::get('/', Admin\DashboardController::class)->name('dashboard');

// Every kind of content has the same screens. See Admin\RecordController.
$contents = [
    'news' => Admin\NewsController::class,
    'blog' => Admin\BlogPostController::class,
    'projects' => Admin\ProjectController::class,
    'announcements' => Admin\AnnouncementController::class,
    'officials' => Admin\OfficialController::class,
    'offers' => Admin\OfferController::class,
    'community-photos' => Admin\CommunityPhotoController::class,
    'partner-logos' => Admin\PartnerLogoController::class,
    'team' => Admin\TeamMemberController::class,
    'links' => Admin\LinkController::class,
];

foreach ($contents as $resource => $controller) {
    Route::delete($resource, [$controller, 'destroyMany'])->name("$resource.destroy-many");
    Route::post("$resource/{record}/move", [$controller, 'move'])->name("$resource.move");
    Route::resource($resource, $controller)->except('show')->parameters([$resource => 'record']);
}

Route::get('content/{page}', [Admin\ContentController::class, 'edit'])->name('content.edit');
Route::put('content/{page}', [Admin\ContentController::class, 'update'])->name('content.update');

Route::prefix('requests/{type}')->name('requests.')->controller(Admin\ServiceRequestController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('{record}', 'show')->name('show');
    Route::put('{record}', 'update')->name('update');
    Route::delete('{record}', 'destroy')->name('destroy');
    Route::get('{record}/receipt', 'receipt')->name('receipt');
});

Route::resource('messages', Admin\ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);

Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
