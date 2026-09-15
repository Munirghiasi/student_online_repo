<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureUserIsTeacher Middleware
 * 
 * This middleware checks if the authenticated user has the 'teacher' role.
 * It prevents students and non-authenticated users from accessing teacher-only routes.
 */
class EnsureUserIsTeacher
{
    /**
     * Handle an incoming request.
     * 
     * Checks if the authenticated user has the 'teacher' role.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and has teacher role
        if (!auth()->check() || !auth()->user()->isTeacher()) {
            // If not teacher, redirect to dashboard with error message
            return redirect()->route('dashboard')
                ->with('error', 'Access denied. Teacher privileges required.');
        }

        // If user is teacher, allow the request to continue
        return $next($request);
    }
}
