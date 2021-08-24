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
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\Promotion $promotion
     * @param array $data
     */
    public function update(Promotion $promotion, array $data): void;
}
