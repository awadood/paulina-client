<?php
declare(strict_types=1);

namespace Paulina\Service\Repository\Contracts;

use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface IServiceRepository
 * @package Paulina\Service\Repository\Contracts
 * @author Abdul Wadood
 */
interface IServiceRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $serviceId
     * @param array $data
     */
    public function update(int $serviceId, array $data): void;
}
