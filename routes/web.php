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
| Each page can be opened as /name or /name.php (for example /login
| or /login.php). The files call the StudyFlow API over HTTP.
|
*/

Route::get('/', [StudyFlowController::class, 'page'])->defaults('page', 'index');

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

    Route::get('/' . $page . '.php', [StudyFlowController::class, 'page'])->defaults('page', $page);

    // Old .html links redirect to the .php page.
    Route::redirect('/' . $page . '.html', '/' . $page . '.php', 301);
}

Route::get('/index.php', [StudyFlowController::class, 'page'])->defaults('page', 'index');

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
