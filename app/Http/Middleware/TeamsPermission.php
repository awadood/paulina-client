<?php
declare(strict_types=1);

namespace App\Http\Middleware;

/**
 * it sets the team id globally so the roles and permissions can be accessed.
 * @author Abdul Wadood
 */
class TeamsPermission
{
    /**
     * @param $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, \Closure $next): mixed
    {
        $user = auth()->user();
        if (!empty($user)) {
            // session value set on login
            $teamId = $user->client ? $user->client->id : 0;
            app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId($teamId);
        }

        // other custom ways to get team_id
        /*if(!empty(auth('api')->user())){
            // `getTeamIdFromToken()` example of custom method for getting the set team_id
            app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId(auth('api')->user()->getTeamIdFromToken());
        }*/

        return $next($request);
    }
}
