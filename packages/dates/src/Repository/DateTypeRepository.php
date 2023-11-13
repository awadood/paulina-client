<?php

declare(strict_types=1);

namespace Paulina\Dates\Repository;

use App\Models\DateType;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Dates\Repository\Contracts\IDateTypeRepository;

/**
 * Class DateTypeRepository
 * @package Paulina\Dates\Repository
 * @author Abdul Wadood
 */
class DateTypeRepository extends BaseRepository implements IDateTypeRepository
{
    protected string $model = DateType::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return DateType::where('client_id', $clientId)->orderBy('active', 'desc')->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(DateType $dateType, array $data): void
    {
        $dateType->update($data);
    }
}
