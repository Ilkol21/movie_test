<?php
namespace App\Services;

use App\Models\Person;
use App\Repositories\Person\PersonRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PersonService
{
    public function __construct(protected PersonRepositoryInterface $personRepository) {}

    public function createPerson(Request $request): Person
    {
        $data = $request->validated();

        $person = $this->personRepository->create(Arr::except($data, ['tags', 'photo']));

        if (!empty($data['tags'])) {
            $person->tags()->sync($data['tags']);
        }

        if ($request->hasFile('photo')) {
            $person->addMediaFromRequest('photo')->toMediaCollection('photo');
        }

        return $person;
    }

    public function updatePerson(Request $request, Person $person): Person
    {
        $data = $request->validated();

        $person->update(Arr::except($data, ['tags', 'photo']));

        $person->tags()->sync($data['tags'] ?? []);

        if ($request->hasFile('photo')) {
            $person->clearMediaCollection('photo');
            $person->addMediaFromRequest('photo')->toMediaCollection('photo');
        }

        return $person;
    }
}
