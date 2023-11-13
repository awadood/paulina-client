<?php

declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EducationLevel;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Ems\Repository\Contracts\IEducationLevelRepository;

/**
 * Class EducationLevelRepository
 * @package Paulina\Ems\Repository
 * @author Abdul Wadood
 */
class EducationLevelRepository extends BaseRepository implements IEducationLevelRepository
{
    protected string $model = EducationLevel::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EducationLevel::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EducationLevel $educationLevel, array $data): void
    {
        $educationLevel->update($data);
    }
}
