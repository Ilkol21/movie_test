<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Repositories\Movie\MovieRepositoryInterface;

class HomeController extends Controller
{
    public function index(MovieRepositoryInterface $movieRepository)
    {
        $movies = $movieRepository->getVisiblePaginated(12);
        return view('client.home', compact('movies'));
    }
}
