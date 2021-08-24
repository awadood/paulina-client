<?php
declare(strict_types=1);

namespace Paulina\Ems\Repository;

use App\Models\EmployeeEducationLevel;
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
    protected string $model = EmployeeEducationLevel::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return EmployeeEducationLevel::where('client_id', $clientId)->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(EmployeeEducationLevel $educationLevel, array $data): void
    {
        $educationLevel->update($data);
    }
}
