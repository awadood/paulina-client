<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository\Contracts;

use App\Models\Leave;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ILeaveRepository
 * @package Paulina\Ems\Repository\Contracts
 * @author Abdul Wadood
 */
interface ILeaveRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;
    /**
     * @param \App\Models\Leave $leave
     * @param array $data
     */
    public function update(Leave $leave, array $data): void;
}
