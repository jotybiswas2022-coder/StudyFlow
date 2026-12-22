<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

abstract class Controller
{
    use ApiResponse;

    /**
     * Ensure the authenticated student owns the given record.
     * Records that belong to another student are treated as not found.
     */
    protected function owned(Request $request, Model $model): Model
    {
        abort_unless((int) $model->user_id === (int) $request->user()->id, 404);

        return $model;
    }

    /**
     * Parse a per-page value in a safe range.
     */
    protected function perPage(Request $request, int $default = 10, int $max = 100): int
    {
        return max(1, min($max, (int) $request->integer('per_page', $default)));
    }
}
