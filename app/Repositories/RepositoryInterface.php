<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface RepositoryInterface
{
    public function first(array $params): ?Model;

    public function firstOr404(array $params): Model;

    public function get(array $params): Collection;

    public function getOr404(array $params): Collection;

    public function all(): Collection;

    public function allOr404(): Collection;
}
