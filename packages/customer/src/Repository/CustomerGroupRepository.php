<?php

declare(strict_types=1);

namespace Paulina\Customer\Repository;

use App\Models\CustomerGroup;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Customer\Repository\Contracts\ICustomerGroupRepository;

/**
 * Class CustomerGroupRepository
 * @package Paulina\Customer\Repository
 * @author Abdul Wadood
 */
class CustomerGroupRepository extends BaseRepository implements ICustomerGroupRepository
{
    protected string $model = CustomerGroup::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return CustomerGroup::where('client_id', $clientId)
            ->where('active', true)
            ->orderBy('default', 'desc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function update(CustomerGroup $customerGroup, array $data): void
    {
        $customerGroup->update($data);
    }
}
