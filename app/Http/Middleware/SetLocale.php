<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
   public function handle($request, Closure $next)
{
    $lang = substr((string) $request->header('Accept-Language', 'ar'), 0, 2);
    app()->setLocale(in_array($lang, ['ar', 'en']) ? $lang : 'ar');

    return $next($request);
}
}
