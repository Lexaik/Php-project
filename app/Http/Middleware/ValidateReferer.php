<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateReferer
{
    public function handle(Request $request, Closure $next)
    {
        // Проверяем только POST, PUT, PATCH, DELETE запросы
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $referer = $request->headers->get('referer');
            $host = $request->getHost();

            // Проверяем, что запрос пришел с нашего домена
            if ($referer && !str_contains($referer, $host)) {
                abort(403, 'Invalid request origin.');
            }
        }

        return $next($request);
    }
}
