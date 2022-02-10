<?php
declare(strict_types=1);

namespace Paulina\Customer\Repository;

use App\Models\Customer;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;

/**
 * Class CustomerRepository
 * @package Paulina\Customer\Repository
 * @author Abdul Wadood
 */
class CustomerRepository extends BaseRepository implements ICustomerRepository
{
    protected string $model = Customer::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Customer::with('group')->where('client_id', $clientId)->get();
    }

    /**
     * @inheritDoc
     */
    public function search(int $clientId, array $criteria): Collection|static
    {
        $builder = Customer::where('client_id', $clientId)->where(function ($query) use ($criteria) {
            foreach ($criteria as $condition) {
                $query->orWhere($condition['col'], $condition['op'], $condition['value']);
            }
        });

        return $builder->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Customer $customer, array $data): void
    {
        $customer->update($data);
    }
}
