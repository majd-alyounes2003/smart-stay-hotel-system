<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * التحكم بالصلاحيات (RBAC).
 * الاستخدام بالراوت: ->middleware('role:admin,receptionist')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'ما عندك صلاحية.'], 403);
            }
            abort(403, 'ما عندك صلاحية لهالصفحة.');
        }

        return $next($request);
    }
}
