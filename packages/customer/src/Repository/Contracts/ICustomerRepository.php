<?php

declare(strict_types=1);

namespace Paulina\Customer\Repository\Contracts;

use App\Models\Customer;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface ICustomerRepository
 * @package Paulina\Customer\Repository\Contracts
 * @author Abdul Wadood
 */
interface ICustomerRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function list(int $clientId): Collection;

    /**
     * @param int $clientId
     * @param array $criteria
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function search(int $clientId, array $criteria): Collection;

    /**
     * @param \App\Models\Customer $customer
     * @param array $data
     */
    public function update(Customer $customer, array $data): void;
}
