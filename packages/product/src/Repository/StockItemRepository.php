<?php

declare(strict_types=1);

namespace Paulina\Product\Repository;

use App\Models\ProductStockItem;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Product\Repository\Contracts\IStockItemRepository;

/**
 * Class StockItemRepository
 * @package Paulina\Product\Repository
 * @author Abdul Wadood
 */
class StockItemRepository extends BaseRepository implements IStockItemRepository
{
    protected string $model = ProductStockItem::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return ProductStockItem::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(ProductStockItem $stockItem, array $data): void
    {
        $stockItem->update($data);
    }
}
