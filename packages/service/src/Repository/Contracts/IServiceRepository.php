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
    public function list(int $clientId): Collection|static;

    /**
     * @param int $clientId
     * @param array $criteria the conditions combined with or operator
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function search(int $clientId, array $criteria): Collection|static;

    /**
     * @param \App\Models\Service $service
     * @param array $data
     */
    public function update(Service $service, array $data): void;
}
