<?php

declare(strict_types=1);

namespace Paulina\Promotion\Repository\Contracts;

use App\Models\Promotion;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IPromotionRepository
 * @package Paulina\Promotion\Repository\Contracts
 * @author Abdul Wadood
 */
interface IPromotionRepository extends IBaseRepository
{
    /**
     * @param int $clientId the client id
     * @param array $promotionIds the IDs of the promotions to fetch. if it is
     * an empty array then all the promotions against the given $clientId.
     * @param boolean $active whether to fetch active or inactive promotions.
     * if $active is null, both active/inactive promtions are fetched.
     * @return \Illuminate\Database\Eloquent\Collection the fetched promotions
     */
    public function list(int $clientId, array $promotionIds = [], bool $active = null): Collection|static;

    /**
     * @param \App\Models\Promotion $promotion
     * @param array $data
     */
    public function update(Promotion $promotion, array $data): void;

    /**
     * updates the promotion status to STOPPED
     *
     * @param \App\Models\Promotion $promotion
     * @param string $patch either renew, or start or stop
     * @param array $data contains from_date and to_date if patch is renew, 
     * otherwise it is considered void
     */
    public function updatePatch(Promotion $promotion, string $patch, array $data): void;

    /**
     * creates a promotion along with the default status. If end date has
     * passed then the promotion status is COMPLETED
     *
     * @param int $clientId
     * @param array $data
     * @return \App\Models\Promotion
     */
    public function createPromotion(int $clientId, array $data): Promotion;
}
