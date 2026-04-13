<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SafeErrorHandling
{
    /**
     * Handle the request.
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            return $next($request);
        } catch (\Throwable $e) {
            \Log::error('Application Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
