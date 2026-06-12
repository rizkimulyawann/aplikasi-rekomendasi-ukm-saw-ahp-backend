<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogCsrf
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log setelah CSRF check (middleware ini dipanggil setelah VerifyCsrfToken)
        $response = $next($request);

        // Log setelah CSRF check
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            if ($response->getStatusCode() === 419) {
                Log::error('CSRF Check - Token Mismatch', [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'has_token' => $request->has('_token'),
                ]);
            } else {
                $sessionToken = 'NO SESSION';
                if ($request->hasSession()) {
                    $sessionToken = $request->session()->has('_token') ? 'EXISTS' : 'NOT EXISTS';
                }
                
                Log::info('CSRF Check - Passed', [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'status' => $response->getStatusCode(),
                    'has_session' => $request->hasSession(),
                    'session_token' => $sessionToken,
                ]);
            }
        }

        return $response;
    }
}
