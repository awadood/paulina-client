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
        return ServiceGroup::with('services')->where('client_id', $clientId)->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $serviceGroupId, array $data): void
    {
        $serviceGroup = ServiceGroup::findOrFail($serviceGroupId);
        $serviceGroup->update($data);
    }
}
