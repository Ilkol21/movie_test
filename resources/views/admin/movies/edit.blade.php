@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('Edit Movie') }}: {{ $movie->title }}</h1>
        <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">{{ __('Back to list') }}</a>
    </div>

    <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.movies._form', [
            'movie' => $movie,
            'persons' => $persons,
            'tags' => $tags
        ])

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
        </div>
    </form>
@endsection
