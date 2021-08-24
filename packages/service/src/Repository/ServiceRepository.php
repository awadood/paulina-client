<?php
declare(strict_types=1);

namespace Paulina\Service\Repository;

use App\Models\Service;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Service\Repository\Contracts\IServiceRepository;

/**
 * Class ServiceRepository
 * @package Paulina\Service\Repository
 * @author Abdul Wadood
 */
class ServiceRepository extends BaseRepository implements IServiceRepository
{
    protected string $model = Service::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Service::where('client_id', $clientId)->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $serviceId, array $data): void
    {
        $service = Service::findOrFail($serviceId);
        $service->update($data);
    }
}
