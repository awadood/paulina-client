<?php
declare(strict_types=1);

namespace App\Repository\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Class IImportantDateRepository
 * @package App\Repository\Contracts
 * @author Abdul Wadood
 */
interface IImportantDateRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $importantDateId
     * @param array $data
     */
    public function update(int $importantDateId, array $data): void;
}
