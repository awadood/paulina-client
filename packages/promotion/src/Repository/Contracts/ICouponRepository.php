<?php

declare(strict_types=1);

namespace Paulina\Promotion\Repository\Contracts;

use App\Models\PromotionCoupon;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ICouponRepository
 * @package Paulina\Promotion\Repository\Contracts
 * @author Abdul Wadood
 */
interface ICouponRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\PromotionCoupon $coupon
     * @param array $data
     */
    public function update(PromotionCoupon $coupon, array $data): void;
}
