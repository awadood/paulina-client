<?php

declare(strict_types=1);

namespace Paulina\Tax\Repository;

use App\Models\TaxClass;
use App\Models\TaxRate;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Tax\Repository\Contracts\ITaxRepository;

/**
 * Class TaxRepository
 * @package Paulina\Tax\Repository
 * @author Abdul Wadood
 */
class TaxRepository extends BaseRepository implements ITaxRepository
{
    protected string $model = TaxRate::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection
    {
        return TaxRate::orderBy('code')->get();
    }

    /**
     * @inheritDoc
     */
    public function listTaxClasses(int $clientId): Collection
    {
        return TaxClass::all();
    }

    /**
     * @inheritDoc
     */
    public function update(TaxRate $tax, array $data): void
    {
        $tax->update($data);
    }
}
