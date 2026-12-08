<?php

namespace App\Http\Middleware;

use App\Support\CabinetCourant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pose le cabinet PostgreSQL après la session, avant les lectures métier. */
class CabinetPostgres
{
    public function handle(Request $request, Closure $next): Response
    {
        CabinetCourant::synchroniser();

        return $next($request);
    }
}
