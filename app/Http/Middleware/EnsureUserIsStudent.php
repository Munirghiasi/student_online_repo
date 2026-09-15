<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureUserIsStudent Middleware
 * 
 * This middleware checks if the authenticated user has the 'student' role.
 * It prevents teachers and admins from accessing student-only routes.
 */
class EnsureUserIsStudent
{
    /**
     * Handle an incoming request.
     * 
     * Checks if the authenticated user has the 'student' role.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and has student role
        if (!auth()->check() || !auth()->user()->isStudent()) {
            // If not student, redirect to dashboard with error message
            return redirect()->route('dashboard')
                ->with('error', 'Access denied. Student privileges required.');
        }

        // If user is student, allow the request to continue
        return $next($request);
    }
}
