<?php

namespace App\Repositories\Movie;

use App\Enums\MovieStatus;
use App\Models\Movie;
use App\Repositories\Movie\MovieRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MovieRepository implements MovieRepositoryInterface
{

    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Movie::latest()->paginate($perPage);
    }

    public function getVisiblePaginated(int $perPage = 12): LengthAwarePaginator
    {
        return Movie::where('status', MovieStatus::SHOW)
            ->latest()
            ->paginate($perPage);
    }

    public function findVisibleBySlug(string $slug): Movie
    {
        $movie = Movie::where('slug', $slug)
            ->where('status', MovieStatus::SHOW)
            ->first();

        if (!$movie) {
            throw new ModelNotFoundException("Movie not found or is hidden.");
        }

        $movie->load('tags', 'cast', 'media');

        return $movie;
    }

    public function findById(int $id): ?Movie
    {
        return Movie::find($id);
    }

    public function create(array $data): Movie
    {
        return Movie::create($data);
    }

    public function update(int $id, array $data): ?Movie
    {
        $movie = $this->findById($id);
        if ($movie) {
            $movie->update($data);
            return $movie;
        }
        return null;
    }

    public function delete(int $id): bool
    {
        return Movie::destroy($id);
    }
}
