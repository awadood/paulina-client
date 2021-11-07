<?php
declare(strict_types=1);

namespace App\Transformers;

use App\Models\User;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;

/**
 * Class UserTransformer
 * @package App\Transformers
 * @author Abdul Wadood
 */
class UserTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\User $user
     * @return array
     */
    public function transform(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'audit_trail_viewed_at' => $user->audit_trail_viewed_at,
            'notification_viewed_at' => $user->notification_viewed_at,
            'status_code' => $user->user_status_code,
            'status_reason' => $user->user_status_reason,
            'member_since' => (new Carbon($user->created_at))->toDateTimeString(),

            'client' => fractal($user->client, ClientTransformer::class)->toArray(),

            'permissions' => fractal($user->getAllPermissions(), PermissionTransformer::class)->toArray(),
        ];
    }
}
