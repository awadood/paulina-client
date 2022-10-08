<?php

declare(strict_types=1);

namespace Paulina\Customer\Repository\Contracts;

use App\Models\CustomerGroup;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface ICustomerGroupRepository
 * @package Paulina\Customer\Repository\Contracts
 * @author Abdul Wadood
 */
interface ICustomerGroupRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param \App\Models\CustomerGroup $customerGroup
     * @param array $data
     */
    public function update(CustomerGroup $customerGroup, array $data): void;
}
