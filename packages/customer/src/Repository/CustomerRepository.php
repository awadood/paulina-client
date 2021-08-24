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
        return Customer::where('client_id', $clientId)->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $customerId, array $data): void
    {
        $customer = Customer::findOrFail($customerId);
        $customer->update($data);
    }
}
