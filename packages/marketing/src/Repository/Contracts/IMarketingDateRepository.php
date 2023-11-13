<?php

declare(strict_types=1);

namespace Paulina\Marketing\Repository\Contracts;

use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IMarketingDateRepository
 * @package App\Repository\Contracts
 * @author Abdul Wadood
 */
interface IMarketingDateRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param int $marketingDateId
     * @param array $data
     */
    public function update(int $marketingDateId, array $data): void;
}
