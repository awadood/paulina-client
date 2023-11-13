<?php

declare(strict_types=1);

namespace Paulina\Marketing\Repository;

use App\Models\MarketingProject;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Marketing\Repository\Contracts\IProjectRepository;

/**
 * Class ProjectRepository
 * @package Paulina\Marketing\Repository
 * @author Abdul Wadood
 */
class ProjectRepository extends BaseRepository implements IProjectRepository
{
    protected string $model = MarketingProject::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return MarketingProject::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(MarketingProject $project, array $data): void
    {
        $project->update($data);
    }
}
