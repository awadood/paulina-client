<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeGratuityDemand;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IGratuityDemandRepository;

/**
 * Class GratuityDemandRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class GratuityDemandRepository extends BaseRepository implements IGratuityDemandRepository
{
    protected string $model = EmployeeGratuityDemand::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeGratuityDemand::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeGratuityDemand $gratuityDemand, array $data): void
    {
        $gratuityDemand->update($data);
    }
}
