<?php

namespace App\Repositories\Tag;
use App\Models\Tag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TagRepositoryInterface
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;
    public function getAll(): Collection;
    public function create(array $data): Tag;
    public function delete(int $id): bool;
}
