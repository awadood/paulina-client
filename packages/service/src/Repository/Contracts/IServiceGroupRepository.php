<?php
declare(strict_types=1);

namespace Paulina\Service\Repository\Contracts;

use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface IServiceGroupRepository
 * @package Paulina\Service\Repository\Contracts
 * @author Abdul Wadood
 */
interface IServiceGroupRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $serviceGroupId
     * @param array $data
     */
    public function update(int $serviceGroupId, array $data): void;
}
