<?php
namespace App\Services;

use App\Models\Movie;
use App\Repositories\Movie\MovieRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class MovieService
{
    public function __construct(protected MovieRepositoryInterface $movieRepository) {}

    public function createMovie(Request $request): Movie
    {
        $data = $request->validated();

        $movie = $this->movieRepository->create(Arr::except($data, ['tags', 'cast', 'poster', 'screenshots']));

        if (!empty($data['tags'])) {
            $movie->tags()->sync($data['tags']);
        }

        if (!empty($data['cast'])) {
            $this->syncCast($movie, $data['cast']);
        }

        if ($request->hasFile('poster')) {
            $movie->addMediaFromRequest('poster')->toMediaCollection('poster');
        }

        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $file) {
                $movie->addMedia($file)->toMediaCollection('screenshots');
            }
        }
        return $movie;
    }

    public function updateMovie(Request $request, Movie $movie): Movie
    {
        $data = $request->validated();

        $movie->update(Arr::except($data, ['tags', 'cast', 'poster', 'screenshots']));
        $movie->tags()->sync($data['tags'] ?? []);
        $this->syncCast($movie, $data['cast'] ?? []);

        if ($request->hasFile('poster')) {
            $movie->clearMediaCollection('poster');
            $movie->addMediaFromRequest('poster')->toMediaCollection('poster');
        }

        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $file) {
                $movie->addMedia($file)->toMediaCollection('screenshots');
            }
        }

        return $movie;
    }

    private function syncCast(Movie $movie, array $castData): void
    {
        $syncData = [];
        foreach ($castData as $castItem) {
            if (!empty($castItem['person_id']) && !empty($castItem['role_type'])) {
                $syncData[$castItem['person_id']] = ['role_type' => $castItem['role_type']];
            }
        }
        $movie->cast()->sync($syncData);
    }
}
