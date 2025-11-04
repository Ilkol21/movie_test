<?php

namespace App\Repositories\Movie;
use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MovieRepositoryInterface
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator;
    public function getVisiblePaginated(int $perPage = 12): LengthAwarePaginator;
    public function findById(int $id): ?Movie;

    public function findVisibleBySlug(string $slug): Movie;
    public function create(array $data): Movie;
    public function update(int $id, array $data): ?Movie;
    public function delete(int $id): bool;
}
