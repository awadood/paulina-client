<?php

declare(strict_types=1);

namespace App\Repository\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Class ILegalDateRepository
 * @package App\Repository\Contracts
 * @author Abdul Wadood
 */
interface ILegalDateRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $legalDateId
     * @param array $data
     */
    public function update(int $legalDateId, array $data): void;
}
