<?php

declare(strict_types=1);

namespace Paulina\Service\Repository;

use App\Models\ServiceGroup;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Service\Repository\Contracts\IServiceGroupRepository;

/**
 * Class ServiceGroupRepository
 * @package Paulina\Service\Repository
 * @author Abdul Wadood
 */
class ServiceGroupRepository extends BaseRepository implements IServiceGroupRepository
{
    protected string $model = ServiceGroup::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return ServiceGroup::where('client_id', $clientId)
            ->where('active', true)
            ->orderBy('default', 'desc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function update(ServiceGroup $serviceGroup, array $data): void
    {
        $serviceGroup->update($data);
    }
}
