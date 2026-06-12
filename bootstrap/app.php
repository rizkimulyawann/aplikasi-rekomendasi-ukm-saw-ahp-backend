<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Enable CORS untuk API
        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);
        
        // Log semua request di awal (sebelum CSRF check) untuk debugging
        $middleware->web(prepend: [
            \App\Http\Middleware\LogAllRequests::class,
        ]);
        
        // Log auth untuk debugging (setelah session started)
        $middleware->web(append: [
            \App\Http\Middleware\LogAuth::class,
        ]);
        
        // Register role middleware
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'role.api' => \App\Http\Middleware\CheckRoleApi::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Log CSRF token mismatch errors
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            \Illuminate\Support\Facades\Log::error('CSRF Token Mismatch - UKM Store Blocked', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'route' => $request->route() ? $request->route()->getName() : 'NO ROUTE',
                'has_token' => $request->has('_token'),
                'token' => $request->input('_token') ? substr($request->input('_token'), 0, 20) . '...' : 'NO TOKEN',
                'session_id' => $request->hasSession() ? $request->session()->getId() : 'NO SESSION',
                'user_authenticated' => \Illuminate\Support\Facades\Auth::check(),
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'input_data' => $request->except(['_token', 'password']), // Log input except sensitive data
            ]);
            
            // Redirect back with error message
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Session expired. Please refresh the page and try again.']);
        });
    })->create();
