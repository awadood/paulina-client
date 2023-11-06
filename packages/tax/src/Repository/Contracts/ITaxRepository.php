<?php

declare(strict_types=1);

namespace Paulina\Tax\Repository\Contracts;

use App\Models\TaxRate;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ITaxRepository
 * @package Paulina\Tax\Repository\Contracts
 * @author Abdul Wadood
 */
interface ITaxRepository extends IBaseRepository
{
    /**
     * lists all the taxes active/inactive
     *
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function list(int $clientId): Collection;

    /**
     * lists all the tax classes active/inactive
     *
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function listTaxClasses(int $clientId): Collection;

    /**
     * @param \App\Models\Tax $tax
     * @param array $data
     */
    public function update(TaxRate $tax, array $data): void;
}
