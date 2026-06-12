<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log semua POST/PUT/DELETE request
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            Log::info('LogAuth Middleware - Request', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'route' => $request->route() ? $request->route()->getName() : 'NO ROUTE',
                'user_authenticated' => Auth::check(),
                'user_id' => Auth::id(),
                'user_email' => Auth::user() ? Auth::user()->email : null,
                'session_id' => $request->hasSession() ? $request->session()->getId() : 'NO SESSION',
                'has_session' => $request->hasSession(),
                'has_csrf_token' => $request->has('_token'),
                'csrf_token' => $request->input('_token') ? substr($request->input('_token'), 0, 20) . '...' : 'NO TOKEN',
                'ip' => $request->ip(),
            ]);

            if (!Auth::check()) {
                Log::warning('LogAuth Middleware - User not authenticated', [
                    'intended_url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'route' => $request->route() ? $request->route()->getName() : 'NO ROUTE',
                ]);
            }
        }

        $response = $next($request);

        // Log response status untuk POST/PUT/DELETE
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $redirectUrl = null;
            if ($response->isRedirection() && method_exists($response, 'getTargetUrl')) {
                $redirectUrl = $response->getTargetUrl();
            }
            
            Log::info('LogAuth Middleware - Response', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'status_code' => $response->getStatusCode(),
                'is_redirect' => $response->isRedirection(),
                'redirect_url' => $redirectUrl,
            ]);
        }

        return $response;
    }
}

