<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * it sets the team id globally so the roles and permissions can be accessed.
 *
 * @author Abdul Wadood
 */
class TeamsPermission
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if (!empty($user)) {
            // session value set on login
            setPermissionsTeamId($user->client_id ?? 0);
        }

        return $next($request);
    }
}
