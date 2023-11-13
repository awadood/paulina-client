<?php

declare(strict_types=1);

namespace App\Repository\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Class IClientRepository
 * @package App\Repository\Contracts
 * @author Abdul Wadood
 */
interface IClientRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $branchId
     * @param array $data
     */
    public function update(int $branchId, array $data): void;
}
