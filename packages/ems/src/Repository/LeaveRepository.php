<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\Leave;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\ILeaveRepository;

/**
 * Class LeaveRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class LeaveRepository extends BaseRepository implements ILeaveRepository
{
    protected string $model = Leave::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Leave::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Leave $leave, array $data): void
    {
        $leave->update($data);
    }
}
