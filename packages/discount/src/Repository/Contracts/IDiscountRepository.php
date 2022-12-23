<?php

declare(strict_types=1);

namespace Paulina\Discount\Repository\Contracts;

use App\Models\Discount;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IDiscountRepository
 * @package Paulina\Discount\Repository\Contracts
 * @author Abdul Wadood
 */
interface IDiscountRepository extends IBaseRepository
{
    /**
     * lists all the discounts active/inactive
     *
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * list all the active discounts application for given customer group
     *
     * @param int $clientId
     * @param int|null $customerGroupId
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function listApplicable(int $clientId, ?int $customerGroupId): Collection|static;

    /**
     * @param \App\Models\Discount $discount
     * @param array $data
     */
    public function update(Discount $discount, array $data): void;
}
