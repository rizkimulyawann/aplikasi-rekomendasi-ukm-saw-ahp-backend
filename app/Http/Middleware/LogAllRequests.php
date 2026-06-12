<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogAllRequests
{
    /**
     * Handle an incoming request.
     * Log ALL requests, especially POST/PUT/DELETE to catch CSRF failures
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log semua POST/PUT/DELETE request di awal pipeline
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $sessionId = 'NO SESSION';
            try {
                if ($request->hasSession()) {
                    $sessionId = $request->session()->getId();
                }
            } catch (\Exception $e) {
                $sessionId = 'SESSION ERROR: ' . $e->getMessage();
            }
            
            Log::info('LogAllRequests - EARLY REQUEST', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'route' => $request->route() ? $request->route()->getName() : 'NO ROUTE YET',
                'has_session' => $request->hasSession(),
                'session_id' => $sessionId,
                'has_csrf_token' => $request->has('_token'),
                'csrf_token_preview' => $request->input('_token') ? substr($request->input('_token'), 0, 20) . '...' : 'NO TOKEN',
                'user_agent' => $request->userAgent(),
                'ip' => $request->ip(),
                'content_type' => $request->header('Content-Type'),
            ]);
        }

        $response = $next($request);

        // Log response untuk POST/PUT/DELETE
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $redirectUrl = null;
            if ($response->isRedirection()) {
                if (method_exists($response, 'getTargetUrl')) {
                    $redirectUrl = $response->getTargetUrl();
                } elseif ($response->headers->has('Location')) {
                    $redirectUrl = $response->headers->get('Location');
                }
            }
            
            Log::info('LogAllRequests - EARLY RESPONSE', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'status_code' => $response->getStatusCode(),
                'is_redirect' => $response->isRedirection(),
                'redirect_url' => $redirectUrl,
                'is_419' => $response->getStatusCode() === 419,
            ]);
        }

        return $response;
    }
}

