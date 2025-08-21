<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\HttpException;

abstract class BaseRepository implements RepositoryInterface
{
    protected const MODEL = '';

    protected function getBuilder(): Builder
    {
        return (new (static::MODEL))->newQuery();
    }

    public function first(array $params): ?Model
    {
        $qb = $this->getBuilder();

        foreach ($params as $param => $value) {
            $qb->where($param, '=', $value);
        }

        return $qb->first();
    }

    public function firstOr404(array $params): Model
    {
        $model = $this->first($params);

        if ($model === null) {
            throw new HttpException('Model Not Found', 404);
        }

        return $model;
    }

    public function get(array $params): Collection
    {
        $qb = $this->getBuilder();
        foreach ($params as $param => $value) {
            $qb->where($param, '=', $value);
        }

        return $qb->get();
    }

    public function getOr404(array $params): Collection
    {
        $collection = $this->get($params);

        if($collection->isEmpty()) {
            throw new HttpException('Models Not Found', 404);
        }

        return $collection;
    }

    public function all(): Collection
    {
        return $this->getBuilder()->get();
    }

    public function allOr404(): Collection
    {
        $all = $this->all();

        if($all->isEmpty()) {
            throw new HttpException('Models Not Found', 404);
        }

        return $all;
    }
}
