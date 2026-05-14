<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            abort(403, 'Unauthorized.');
        }

        $user = auth()->user();

        // If no roles specified, allow access
        if (empty($roles)) {
            return $next($request);
        }

        // Flatten roles (handle both comma and pipe separated)
        $allowedRoles = [];
        foreach ($roles as $role) {
            // Split by both comma and pipe to be flexible
            $allowedRoles = array_merge($allowedRoles, preg_split('/[,|]/', $role));
        }

        // Trim and filter empty values
        $allowedRoles = array_filter(array_map('trim', $allowedRoles));

        // Check if user's role is in allowed roles
        if (!in_array($user->role, $allowedRoles, true)) {
            abort(403, 'You do not have permission to access this page. User role: ' . $user->role . ', Allowed: ' . implode(', ', $allowedRoles));
        }

        return $next($request);
    }
}
