<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\StudyPlanController;
use App\Http\Controllers\Api\StudySessionController;
use App\Http\Controllers\Api\SubjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Focusly REST API
|--------------------------------------------------------------------------
*/

// ---------- Public authentication routes (rate limited) ----------
Route::middleware('throttle:auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// ---------- Protected routes (Sanctum) ----------
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    // Auth & profile
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/profile/avatar', [AuthController::class, 'uploadAvatar']);
    Route::delete('/profile/avatar', [AuthController::class, 'deleteAvatar']);
    Route::put('/profile/password', [AuthController::class, 'changePassword']);
    Route::put('/settings', [AuthController::class, 'updateSettings']);

    // Dashboard & analytics
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/analytics', [AnalyticsController::class, 'index']);

    // Subjects
    Route::get('/subjects', [SubjectController::class, 'index']);
    Route::post('/subjects', [SubjectController::class, 'store']);
    Route::get('/subjects/{subject}', [SubjectController::class, 'show']);
    Route::put('/subjects/{subject}', [SubjectController::class, 'update']);
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy']);

    // Study plans
    Route::get('/study-plans', [StudyPlanController::class, 'index']);
    Route::post('/study-plans', [StudyPlanController::class, 'store']);
    Route::get('/study-plans/{studyPlan}', [StudyPlanController::class, 'show']);
    Route::put('/study-plans/{studyPlan}', [StudyPlanController::class, 'update']);
    Route::patch('/study-plans/{studyPlan}/complete', [StudyPlanController::class, 'toggleComplete']);
    Route::delete('/study-plans/{studyPlan}', [StudyPlanController::class, 'destroy']);

    // Assignments
    Route::get('/assignments', [AssignmentController::class, 'index']);
    Route::post('/assignments', [AssignmentController::class, 'store']);
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show']);
    Route::put('/assignments/{assignment}', [AssignmentController::class, 'update']);
    Route::patch('/assignments/{assignment}/status', [AssignmentController::class, 'updateStatus']);
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy']);

    // Exams
    Route::get('/exams', [ExamController::class, 'index']);
    Route::post('/exams', [ExamController::class, 'store']);
    Route::get('/exams/{exam}', [ExamController::class, 'show']);
    Route::put('/exams/{exam}', [ExamController::class, 'update']);
    Route::delete('/exams/{exam}', [ExamController::class, 'destroy']);

    // Notes
    Route::get('/notes', [NoteController::class, 'index']);
    Route::post('/notes', [NoteController::class, 'store']);
    Route::get('/notes/{note}', [NoteController::class, 'show']);
    Route::put('/notes/{note}', [NoteController::class, 'update']);
    Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin']);
    Route::delete('/notes/{note}', [NoteController::class, 'destroy']);

    // Study sessions
    Route::get('/study-sessions', [StudySessionController::class, 'index']);
    Route::post('/study-sessions', [StudySessionController::class, 'store']);
    Route::get('/study-sessions/{studySession}', [StudySessionController::class, 'show']);
    Route::delete('/study-sessions/{studySession}', [StudySessionController::class, 'destroy']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/clear', [NotificationController::class, 'clearAll']);
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);

    // Admin panel (requires is_admin = 1)
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/overview', [AdminController::class, 'overview']);
        Route::get('/users', [AdminController::class, 'users']);
        Route::patch('/users/{user}/admin', [AdminController::class, 'updateAdmin']);
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser']);
        Route::get('/contacts', [AdminController::class, 'contacts']);
        Route::delete('/contacts/{contact}', [AdminController::class, 'destroyContact']);
    });
});
