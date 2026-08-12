<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCmsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('cms_user')) {
            return redirect()->route('cms.login');
        }

        return $next($request);
    }
}
