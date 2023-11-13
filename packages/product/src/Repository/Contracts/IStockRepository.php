<?php

declare(strict_types=1);

namespace Paulina\Product\Repository\Contracts;

use App\Models\ProductStock;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IStockRepository
 * @package Paulina\Product\Repository\Contracts
 * @author Abdul Wadood
 */
interface IStockRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\ProductStock $stock
     * @param array $data
     */
    public function update(ProductStock $stock, array $data): void;
}
