<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleAuthorization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Comma-separated list of allowed roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();

        // Super Admin always has full access
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Finance role MUST NEVER access membership data (explicit prompt requirement)
        if ($user->role === 'finance_department' && in_array('membership', $roles)) {
            abort(403, 'Access denied. The Finance Department is strictly restricted from viewing private membership data.');
        }

        // Check if user role is in allowed list
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized. Your administrative role (' . ($user->role ? ucwords(str_replace('_', ' ', $user->role)) : 'None') . ') does not hold permission to access this module.');
        }

        return $next($request);
    }
}
