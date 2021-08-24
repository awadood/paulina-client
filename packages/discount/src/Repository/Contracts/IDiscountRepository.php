<?php
declare(strict_types=1);

namespace Paulina\Discount\Repository\Contracts;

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
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $discountId
     * @param array $data
     */
    public function update(int $discountId, array $data): void;
}
