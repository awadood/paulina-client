<?php

declare(strict_types=1);

namespace Paulina\Marketing\Repository\Contracts;

use App\Models\MarketingProject;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IProjectRepository
 * @package Paulina\Marketing\Repository\Contracts
 * @author Abdul Wadood
 */
interface IProjectRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\MarketingProject $project
     * @param array $data
     */
    public function update(MarketingProject $project, array $data): void;
}
