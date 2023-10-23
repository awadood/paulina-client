<?php

declare(strict_types=1);

namespace Paulina\Product\Repository\Contracts;

use App\Models\Product;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IProductRepository
 * @package Paulina\Product\Repository\Contracts
 * @author Abdul Wadood
 */
interface IProductRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param int $clientId
     * @param array $criteria the conditions combined with or operator
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function search(int $clientId, array $criteria): Collection|static;

    /**
     * @param \App\Models\Product $product
     * @param array $data
     */
    public function update(Product $product, array $data): void;
}
