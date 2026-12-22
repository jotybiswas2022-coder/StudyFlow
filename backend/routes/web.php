<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'StudyFlow API',
        'tagline' => 'Plan Better. Study Smarter. Achieve More.',
        'version' => '1.0.0',
        'api_base' => url('/api'),
        'health' => url('/up'),
        'frontend' => config('app.frontend_url'),
    ]);
});
