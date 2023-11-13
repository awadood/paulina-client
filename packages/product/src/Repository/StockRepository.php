<?php

declare(strict_types=1);

namespace Paulina\Product\Repository;

use App\Models\ProductStock;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Product\Repository\Contracts\IStockRepository;

/**
 * Class StockRepository
 * @package Paulina\Product\Repository
 * @author Abdul Wadood
 */
class StockRepository extends BaseRepository implements IStockRepository
{
    protected string $model = ProductStock::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return ProductStock::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(ProductStock $stock, array $data): void
    {
        $stock->update($data);
    }
}
