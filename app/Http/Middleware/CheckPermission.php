<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        if (!auth()->guard('admin')->check()) {
            abort(401, 'Unauthorized');
        }

        $user = auth()->guard('admin')->user();

        if (!method_exists($user, 'hasPermission') || !$user->hasPermission($permission)) {
            abort(403, 'Forbidden: Missing permission');
        }

        return $next($request);
    }
}
