<?php

declare(strict_types=1);

namespace Paulina\Product\Repository\Contracts;

use App\Models\ProductGroup;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface IProductGroupRepository
 * @package Paulina\Product\Repository\Contracts
 * @author Abdul Wadood
 */
interface IProductGroupRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\ProductGroup $productGroup
     * @param array $data
     */
    public function update(ProductGroup $productGroup, array $data): void;
}
