<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('AdminAuth middleware ejecutándose', [
            'url' => $request->url(),
            'admin_authenticated' => Auth::guard('admin')->check(),
            'session_id' => $request->session()->getId()
        ]);

        if (!Auth::guard('admin')->check()) {
            Log::info('Admin no autenticado, redirigiendo a login');
            return redirect()->route('admin.login');
        }

        Log::info('Admin autenticado, continuando');
        return $next($request);
    }
} 