<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureUserIsAdmin Middleware
 * 
 * This middleware checks if the authenticated user has the 'admin' role.
 * In the MVC pattern, middleware sits between Routes and Controllers,
 * intercepting requests to enforce access control rules.
 * 
 * If the user is not an admin, they are redirected to the dashboard with an error message.
 */
class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     * 
     * This method is called automatically by Laravel when the middleware is applied to a route.
     * It checks if the authenticated user has the 'admin' role.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and has admin role
        // auth()->user() gets the currently logged-in user
        // isAdmin() is a helper method we defined in the User model
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            // If not admin, redirect to dashboard with error message
            // session()->flash() stores a message that will be shown once
            return redirect()->route('dashboard')
                ->with('error', 'Access denied. Admin privileges required.');
        }

        // If user is admin, allow the request to continue to the controller
        return $next($request);
    }
}
