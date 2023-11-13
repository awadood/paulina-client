<?php

declare(strict_types=1);

namespace Paulina\Product\Repository;

use App\Models\ProductGroup;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Product\Repository\Contracts\IProductGroupRepository;

/**
 * Class ProductGroupRepository
 * @package Paulina\Product\Repository
 * @author Abdul Wadood
 */
class ProductGroupRepository extends BaseRepository implements IProductGroupRepository
{
    protected string $model = ProductGroup::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return ProductGroup::where('client_id', $clientId)
            ->orderBy('active', 'desc')
            ->orderBy('default', 'desc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function update(ProductGroup $productGroup, array $data): void
    {
        $productGroup->update($data);
    }
}
