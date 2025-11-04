<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMovieRequest;
use App\Http\Requests\Admin\UpdateMovieRequest;
use App\Models\Movie;
use App\Repositories\Movie\MovieRepositoryInterface;
use App\Repositories\Person\PersonRepositoryInterface;
use App\Repositories\Tag\TagRepositoryInterface;
use App\Services\MovieService;

class MovieController extends Controller
{
    public function __construct(
        protected MovieService $movieService,
        protected MovieRepositoryInterface $movieRepository,
        protected PersonRepositoryInterface $personRepository,
        protected TagRepositoryInterface $tagRepository
    ) {}

    public function index()
    {
        $movies = $this->movieRepository->getAllPaginated(20);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $persons = $this->personRepository->getAll();
        $tags = $this->tagRepository->getAll();
        return view('admin.movies.create', compact('persons', 'tags'));
    }

    public function store(StoreMovieRequest $request)
    {
        $this->movieService->createMovie($request);
        return redirect()->route('admin.movies.index')->with('success', 'Фільм успішно створено.');
    }

    public function edit(Movie $movie)
    {
        $persons = $this->personRepository->getAll();
        $tags = $this->tagRepository->getAll();
        $movie->load('tags', 'cast');
        return view('admin.movies.edit', compact('movie', 'persons', 'tags'));
    }

    public function update(UpdateMovieRequest $request, Movie $movie)
    {
        $this->movieService->updateMovie($request, $movie);
        return redirect()->route('admin.movies.index')->with('success', 'Фільм успішно оновлено.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Фільм видалено.');
    }
}
