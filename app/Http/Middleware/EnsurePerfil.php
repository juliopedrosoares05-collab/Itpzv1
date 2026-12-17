<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePerfil
{
    /**
     * @param  list<string>  $perfis
     */
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole($perfis)) {
            abort(403);
        }

        return $next($request);
    }
}
