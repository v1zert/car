<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $canAccessAdmin = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('users.id', Auth::id())
            ->value('roles.can_access_admin');

        if (!$canAccessAdmin) {
            abort(403, 'У вас нет доступа к админ-панели.');
        }

        return $next($request);
    }
}
