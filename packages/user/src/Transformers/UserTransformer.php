<?php

declare(strict_types=1);

namespace Paulina\User\Transformers;

use App\Models\User;
use App\Repository\Contracts\ICoreConfigDataRepository;
use App\Transformers\ClientTransformer;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;
use Paulina\Booking\Transformers\TaxTransformer;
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
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'audit_trail_viewed_at' => $user->audit_trail_viewed_at,
            'notification_viewed_at' => $user->notification_viewed_at,
            'user_status_code' => $user->user_status_code,
            'status_reason' => $user->user_status_reason,
            'member_since' => (new Carbon($user->created_at))->toDateTimeString(),
            'role_id' => $user->roles->first()->id,
            'role_name' => $user->roles->first()->name,
            'avatar' => '',
        ];

        $data['ability'] = [['action' => 'manage', 'resource' => 'all']];
        $data['permissions'] = $user->getAllPermissions()->pluck('name')->all();

        if ($user->is_client) {
            $data['client'] = fractal($user->client, ClientTransformer::class)->toArray();
            $data['config'] = $this->repository->getCoreConfigData($user->client->id);
            // TODO whether or not to keep these here or in EMS
            // $data['departments'] = fractal($user->client->departments, DepartmentTransformer::class)->toArray();
            // $data['designations'] = fractal($user->client->designations, DesignationTransformer::class)->toArray();
            $data['taxes'] = fractal($user->client->taxes, TaxTransformer::class)->toArray();
        }

        return $data;
    }
}
