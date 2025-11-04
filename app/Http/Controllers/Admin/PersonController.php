<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePersonRequest;
use App\Http\Requests\Admin\UpdatePersonRequest;
use App\Models\Person;
use App\Repositories\Person\PersonRepositoryInterface;
use App\Repositories\Tag\TagRepositoryInterface;
use App\Services\PersonService;

class PersonController extends Controller
{
    public function __construct(
        protected PersonService $personService,
        protected PersonRepositoryInterface $personRepository,
        protected TagRepositoryInterface $tagRepository
    ) {}

    public function index()
    {
        $persons = $this->personRepository->getAllPaginated(20);
        return view('admin.persons.index', compact('persons'));
    }

    public function create()
    {
        $tags = $this->tagRepository->getAll();
        return view('admin.persons.create', compact('tags'));
    }

    public function store(StorePersonRequest $request)
    {
        $this->personService->createPerson($request);
        return redirect()->route('admin.persons.index')->with('success', 'Персону створено.');
    }

    public function edit(Person $person)
    {
        $tags = $this->tagRepository->getAll();
        $person->load('tags');
        return view('admin.persons.edit', compact('person', 'tags'));
    }

    public function update(UpdatePersonRequest $request, Person $person)
    {
        $this->personService->updatePerson($request, $person);
        return redirect()->route('admin.persons.index')->with('success', 'Персону оновлено.');
    }

    public function destroy(Person $person)
    {
        $person->delete();
        return redirect()->route('admin.persons.index')->with('success', 'Персону видалено.');
    }
}
