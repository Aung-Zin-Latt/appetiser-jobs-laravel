<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Recursive trim + strip_tags on request input while leaving uploaded files unchanged.
 */
final class SanitizeInput
{
    public function handle(Request $request, Closure $next): mixed
    {
        $request->merge($this->sanitize($request->all()));

        return $next($request);
    }

    /**
     * @param  mixed  $value
     * @return mixed
     */
    private function sanitize(mixed $value): mixed
    {
        if ($value instanceof UploadedFile) {
            return $value;
        }

        if (is_array($value)) {
            $sanitized = [];
            foreach ($value as $key => $item) {
                $sanitized[$key] = $this->sanitize($item);
            }

            return $sanitized;
        }

        if (is_string($value)) {
            return strip_tags(trim($value));
        }

        return $value;
    }
}