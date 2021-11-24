<?php
declare(strict_types=1);

namespace App\Repository;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BaseRepository
 * @package App\Repository
 * @author Abdul Wadood
 */
abstract class BaseRepository
{
    protected string $model;

    /**
     * @param string[] $columns
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function all(array $columns = ['*']): Collection|static
    {
        return call_user_func($this->model . '::all', $columns);
    }

    /**
     * @param $id
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function find($id): ?Model
    {
        return call_user_func($this->model . '::find', $id);
    }

    /**
     * @param array $attributes
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function create(array $attributes): Model
    {
        if (!array_key_exists('active', $attributes)) {
            $attributes['active'] = true;
        }

        return call_user_func($this->model . '::create', $attributes);
    }

    /**
     * @param $ids
     * @return int
     */
    public function destroy($ids): int
    {
        return call_user_func($this->model . '::destroy', $ids);
    }
}
