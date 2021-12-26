<?php
declare(strict_types=1);

namespace Paulina\User\Transformers;

use App\Models\User;
use App\Repository\Contracts\ICoreConfigDataRepository;
use App\Transformers\ClientTransformer;
use App\Transformers\PermissionTransformer;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use League\Fractal\TransformerAbstract;
use Paulina\Ems\Transformers\DepartmentTransformer;
use Paulina\Ems\Transformers\DesignationTransformer;

/**
 * Class UserTransformer
 * @package Paulina\User\Transformers
 * @author Abdul Wadood
 */
class UserTransformer extends TransformerAbstract
{
    protected ICoreConfigDataRepository $repository;

    public function __construct()
    {
        $this->repository = app(ICoreConfigDataRepository::class);
    }

    /**
     * @param \App\Models\User $user
     * @return array
     */
    public function transform(User $user): array
    {
        $permissions = Arr::collapse(fractal($user->getAllPermissions(), PermissionTransformer::class)->toArray());
        $coreConfigData = $this->repository->getCoreConfigData($user->client->id);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'audit_trail_viewed_at' => $user->audit_trail_viewed_at,
            'notification_viewed_at' => $user->notification_viewed_at,
            'status_code' => $user->user_status_code,
            'status_reason' => $user->user_status_reason,
            'member_since' => (new Carbon($user->created_at))->toDateTimeString(),
            'role_name' => $user->roles->first()->name,
            'avatar' => '',

            'client' => fractal($user->client, ClientTransformer::class)->toArray(),
            'config' => $coreConfigData,
            'permissions' => $permissions,
            'departments' => fractal($user->client->departments, DepartmentTransformer::class)->toArray(),
            'designations' => fractal($user->client->employeeDesignations, DesignationTransformer::class)->toArray(),

        ];
    }
}
