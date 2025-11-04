<?php

namespace App\Repositories\Person;
use App\Models\Person;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PersonRepositoryInterface
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;
    public function getAll(): Collection;
    public function findById(int $id): ?Person;
    public function create(array $data): Person;
    public function update(int $id, array $data): ?Person;
    public function delete(int $id): bool;
}
