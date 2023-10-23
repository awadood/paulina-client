<?php

declare(strict_types=1);

namespace Paulina\Product\Repository;

use App\Models\Product;
use App\Models\ProductStock;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Product\Repository\Contracts\IProductRepository;

/**
 * Class ProductRepository
 * @package Paulina\Product\Repository
 * @author Abdul Wadood
 */
class ProductRepository extends BaseRepository implements IProductRepository
{
    protected string $model = Product::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        $stock = ProductStock::where('client_id', $clientId)->first();
        return Product::with('stockItemStatus')->with('group')
            ->select('products.*')
            ->leftJoin('product_stock_item_statuses', function ($join) use ($stock) {
                $join->on('products.id', '=', 'product_stock_item_statuses.product_id')
                    ->where('product_stock_item_statuses.product_stock_id', '=', $stock->id);
            })
            ->orderBy('active', 'desc')
            ->orderBy('name')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function search(int $clientId, array $criteria): Collection|static
    {
        $builder = Product::where('client_id', $clientId)->where(function ($query) use ($criteria) {
            foreach ($criteria as $condition) {
                $query->orWhere($condition['col'], $condition['op'], $condition['value']);
            }
        });

        return $builder->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Product $product, array $data): void
    {
        $product->update($data);
    }
}
