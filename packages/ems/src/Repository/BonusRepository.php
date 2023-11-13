<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeBonus;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IBonusRepository;

/**
 * Class BonusRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class BonusRepository extends BaseRepository implements IBonusRepository
{
    protected string $model = EmployeeBonus::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeBonus::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeBonus $bonus, array $data): void
    {
        $bonus->update($data);
    }
}
