<?php

namespace App\Http\Middleware;

use App\Models\PortalUser;
use Closure;
use Illuminate\Http\Request;

class TikusAuthenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $userId = $request->session()->get('tikus_user_id');

        if (!$userId) {
            return redirect()->route('tikus.login');
        }

        $user = PortalUser::find($userId);

        if (!$user) {
            $request->session()->forget(['tikus_user_id', 'tikus_user_role']);
            return redirect()->route('tikus.login');
        }

        view()->share('tikusUser', $user);
        $request->attributes->set('tikus_user', $user);

        return $next($request);
    }
}
