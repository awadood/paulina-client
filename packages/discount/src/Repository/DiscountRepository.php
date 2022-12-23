<?php

declare(strict_types=1);

namespace Paulina\Discount\Repository;

use App\Models\Discount;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Discount\Repository\Contracts\IDiscountRepository;

/**
 * Class DiscountRepository
 * @package Paulina\Discount\Repository
 * @author Abdul Wadood
 */
class DiscountRepository extends BaseRepository implements IDiscountRepository
{
    protected string $model = Discount::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Discount::with('customerGroup')->where('client_id', $clientId)->orderBy('active', 'desc')->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function listApplicable(int $clientId, ?int $customerGroupId): Collection|static
    {
        return Discount::with('customerGroup')
            ->where('client_id', $clientId)
            ->where('active', true)
            ->whereNull('customer_group_id')
            ->orWhere('customer_group_id', $customerGroupId)
            ->orderBy('name')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Discount $discount, array $data): void
    {
        $discount->update($data);
    }
}
