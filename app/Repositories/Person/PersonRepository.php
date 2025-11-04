<?php

namespace App\Repositories\Person;

use App\Models\Person;
use App\Repositories\Person\PersonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PersonRepository implements PersonRepositoryInterface
{

    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Person::latest()->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Person::all();
    }

    public function findById(int $id): ?Person
    {
        return Person::find($id);
    }

    public function create(array $data): Person
    {
        return Person::create($data);
    }

    public function update(int $id, array $data): ?Person
    {
        $person = $this->findById($id);
        if ($person) {
            $person->update($data);
            return $person;
        }
        return null;
    }

    public function delete(int $id): bool
    {
        return Person::destroy($id);
    }
}
