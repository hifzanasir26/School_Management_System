<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Session se language nikalo, default English rakho
        $locale = Session::get('locale', 'en');

        // Laravel app ka locale set karo
        App::setLocale($locale);

        return $next($request);
    }
}
