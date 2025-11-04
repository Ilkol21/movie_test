<?php

namespace App\Repositories\Tag;

use App\Models\Tag;
use App\Repositories\Tag\TagRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TagRepository implements TagRepositoryInterface
{

    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Tag::withCount(['movies', 'persons'])->latest()->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Tag::all();
    }

    public function create(array $data): Tag
    {
        return Tag::create($data);
    }

    public function delete(int $id): bool
    {
        return Tag::destroy($id);
    }
}
