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
        return Service::with('group')->where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Service $service, array $data): void
    {
        $service->update($data);
    }
}
