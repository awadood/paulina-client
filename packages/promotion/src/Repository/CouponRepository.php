<?php

declare(strict_types=1);

namespace Paulina\Promotion\Repository;

use App\Models\PromotionCoupon;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Promotion\Repository\Contracts\ICouponRepository;

/**
 * Class CouponRepository
 * @package Paulina\Promotion\Repository
 * @author Abdul Wadood
 */
class CouponRepository extends BaseRepository implements ICouponRepository
{
    protected string $model = PromotionCoupon::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return PromotionCoupon::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(PromotionCoupon $coupon, array $data): void
    {
        $coupon->update($data);
    }
}
