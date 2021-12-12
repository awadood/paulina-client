<?php
declare(strict_types=1);

namespace Paulina\Product\Repository;

use App\Models\Product;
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
        return Product::where('client_id', $clientId)->orderBy('active', 'desc')->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Product $product, array $data): void
    {
        $product->update($data);
    }
}
