<?php
namespace App\Http\Controllers\Client;

use App\Enums\MovieStatus;
use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Repositories\Movie\MovieRepositoryInterface;

class MovieController extends Controller
{
    public function __construct(protected MovieRepositoryInterface $movieRepository) {}

    /**
     * * @param string $slug
     * @return \Illuminate\View\View
     */
    public function show(string $slug)
    {
        $movie = $this->movieRepository->findVisibleBySlug($slug);

        return view('client.movies.show', compact('movie'));
    }
}
