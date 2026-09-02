<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Allow only authenticated users whose email is in the admin allowlist.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admins = (array) config('auth.admin_emails', []);

        abort_unless(
            Auth::check() && in_array(Auth::user()->email, $admins, true),
            403,
            'You do not have access to the admin panel.'
        );

        return $next($request);
    }
}
