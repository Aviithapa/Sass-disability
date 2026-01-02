<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            abort(401);
        }

        $routeName = $request->route()?->getName();

        // If route has no name → allow
        if (!$routeName) {
            return $next($request);
        }

        /**
         * Expected route format:
         * dashboard.users.index
         * dashboard.roles.create
         */
        $parts = explode('.', $routeName);

        // We need at least: dashboard + resource + action
        if (count($parts) < 3) {
            return $next($request);
        }

        [$prefix, $resource, $action] = $parts;

        $permission = match ($action) {
            'index', 'show' => "view_{$resource}",
            'create', 'store' => "create_{$resource}",
            'edit', 'update' => "edit_{$resource}",
            'delete', 'destroy' => "delete_{$resource}",
            default => null,
        };

        // If no matching permission → allow
        if (!$permission) {
            return $next($request);
        }

        // 🚫 BLOCK ACCESS
        abort_unless($user->can($permission), 403);

        return $next($request);
    }
}
