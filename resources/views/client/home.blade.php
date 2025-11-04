@extends('client.layouts.app')

@section('content')
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

        @forelse ($movies as $movie)
            <div class="col">
                <div class="card movie-card h-100">
                    <a href="{{ route('movie.show', $movie) }}">
                        <img src="{{ $movie->getFirstMediaUrl('poster') }}" class="card-img-top" alt="{{ $movie->title }}">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title text-white">{{ $movie->title }}</h5>
                        <p class="card-text text-muted">{{ $movie->release_year }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center">
                    {{ __('No movies added yet.') }}
                </div>
            </div>
        @endforelse

    </div>

    @if ($movies->hasPages())
        <div class="mt-5">
            {{ $movies->links() }}
        </div>
    @endif
@endsection
