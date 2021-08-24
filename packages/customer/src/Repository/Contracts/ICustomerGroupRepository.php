<?php
declare(strict_types=1);

namespace Paulina\Customer\Repository\Contracts;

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
     * @param int $customerGroupId
     * @param array $data
     */
    public function update(int $customerGroupId, array $data): void;
}
