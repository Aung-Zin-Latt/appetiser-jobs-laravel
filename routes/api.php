<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Versioned JSON API routes
|--------------------------------------------------------------------------
| URL prefix applied by Laravel: /api/v1/*
| Global api group: SanitizeInput (prepended in bootstrap), SubstituteBindings
*/

Route::middleware('throttle:60,1')->prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
        'api' => 'v1',
    ]));
});