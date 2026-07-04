<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            abort(403, 'Não autenticado.');
        }

        if (!$request->user()->hasAnyRole($roles)) {
            abort(403, 'Acesso não autorizado.');
        }

        return $next($request);
    }
}