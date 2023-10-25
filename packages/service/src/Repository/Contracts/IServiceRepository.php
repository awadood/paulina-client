<?php

declare(strict_types=1);

namespace Paulina\Service\Repository\Contracts;

use App\Models\Service;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface IServiceRepository
 * @package Paulina\Service\Repository\Contracts
 * @author Abdul Wadood
 */
interface IServiceRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId, array $serviceIds = [], bool $active = null): Collection|static;

    /**
     * @param \App\Models\Service $service
     * @param array $data
     */
    public function update(Service $service, array $data): void;
}
