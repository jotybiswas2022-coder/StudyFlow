<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves the Focusly frontend pages kept in resources/views/frontend.
 *
 * The pages are plain PHP files (with assets in resources/views/frontend/assets).
 * They talk to the Focusly API (resources/views/backend) over HTTP.
 */
class FocuslyController extends Controller
{
    /**
     * Pages allowed to be served. Anything else is a 404.
     */
    private const PAGES = [
        'admin',
        'analytics',
        'assignments',
        'dashboard',
        'exams',
        'forgot-password',
        'index',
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
    ];

    /**
     * Allowed asset types and their content types.
     */
    private const ASSET_TYPES = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'json' => 'application/json',
        'map' => 'application/json',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
    ];

    /**
     * Serve one Focusly page.
     */
    public function page(string $page = 'index'): BinaryFileResponse
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        $file = resource_path('views/frontend/' . $page . '.php');

        abort_unless(is_file($file), 404);

        return response()->file($file, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    /**
     * Serve a Focusly asset file (CSS, JS, images, fonts).
     */
    public function asset(string $path): BinaryFileResponse
    {
        $root = realpath(resource_path('views/frontend/assets'));

        abort_unless($root !== false, 404);

        $file = realpath($root . DIRECTORY_SEPARATOR . $path);

        abort_unless(
            $file !== false
                && is_file($file)
                && str_starts_with($file, $root . DIRECTORY_SEPARATOR),
            404
        );

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        abort_unless(isset(self::ASSET_TYPES[$extension]), 404);

        return response()->file($file, [
            'Content-Type' => self::ASSET_TYPES[$extension],
        ]);
    }
}
