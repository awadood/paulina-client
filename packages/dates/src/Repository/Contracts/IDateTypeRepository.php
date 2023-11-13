<?php

declare(strict_types=1);

namespace Paulina\Dates\Repository\Contracts;

use App\Models\DateType;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IDateTypeRepository
 * @package Paulina\Dates\Repository\Contracts
 * @author Abdul Wadood
 */
interface IDateTypeRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\DateType $dateType
     * @param array $data
     */
    public function update(DateType $dateType, array $data): void;
}
