<?php

declare(strict_types=1);

namespace Paulina\Product\Repository\Contracts;

use App\Models\ProductStockItem;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IStockItemRepository
 * @package Paulina\Product\Repository\Contracts
 * @author Abdul Wadood
 */
interface IStockItemRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\ProductStockItem $stockItem
     * @param array $data
     */
    public function update(ProductStockItem $stockItem, array $data): void;
}
