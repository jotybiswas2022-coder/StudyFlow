<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StudyFlowController;

/*
|--------------------------------------------------------------------------
| Older project authentication routes
|--------------------------------------------------------------------------
|
| Registered first so the StudyFlow pages below can replace /login and
| /register. The old named routes (login, register, password.*) stay
| available for the old contact and auth views.
|
*/

Auth::routes();

/*
|--------------------------------------------------------------------------
| StudyFlow pages
|--------------------------------------------------------------------------
|
| The StudyFlow frontend lives in resources/views/frontend.
| Each page has a clean URL: /name (for example /login, /dashboard).
| Old /name.php and /name.html links redirect to the clean URL.
|
*/

Route::get('/', [StudyFlowController::class, 'page'])->defaults('page', 'index');
Route::get('/index', [StudyFlowController::class, 'page'])->defaults('page', 'index');

foreach ([
    'analytics',
    'assignments',
    'dashboard',
    'exams',
    'forgot-password',
    'login',
    'notes',
    'notifications',
    'planner',
    'pomodoro',
    'profile',
    'register',
    'reset-password',
    'settings',
    'subjects',
] as $page) {
    $route = Route::get('/' . $page, [StudyFlowController::class, 'page'])->defaults('page', $page);

    // Keep the old named routes (used by the older project views) pointing here.
    if (in_array($page, ['login', 'register'], true)) {
        $route->name($page);
    }

    // .php and .html links redirect to the clean URL.
    Route::redirect('/' . $page . '.php', '/' . $page, 301);
    Route::redirect('/' . $page . '.html', '/' . $page, 301);
}

Route::redirect('/index.php', '/', 301);
Route::redirect('/index.html', '/', 301);

// StudyFlow static assets (resources/views/frontend/assets)
Route::get('/assets/{path}', [StudyFlowController::class, 'asset'])->where('path', '.*');

/*
|--------------------------------------------------------------------------
| Older project pages
|--------------------------------------------------------------------------
*/

Route::get('/contact', [SiteController::class, 'contact'])->name('contact');

// Include admin route file
include('admin.php');
