<?php
declare(strict_types=1);

namespace App\Repository\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class IBaseRepository
 * @package App\Repository\Contracts
 * @author Abdul Wadood
 */
interface IBaseRepository
{
    /**
     * @param string[] $columns
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function all(array $columns = ['*']): Collection|static;

    /**
     * @param $id
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function find($id): ?Model;

    /**
     * @param array $attributes
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function create(array $attributes): Model;

    /**
     * @param $ids
     * @return int
     */
    public function destroy($ids): int;

    /**
     * @param $entity
     * @return int
     * @throws \Exception
     */
    public function disableIfNotDestroy($entity): int;
}
