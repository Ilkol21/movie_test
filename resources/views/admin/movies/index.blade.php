@extends('admin.layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('Movies') }}</h1>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">{{ __('Add New Movie') }}</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                <tr>
                    <th style="width: 80px;">{{ __('Poster') }}</th>
                    <th>{{ __('Title') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Year') }}</th>
                    <th style="width: 200px;">{{ __('Actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($movies as $movie)
                    <tr>
                        <td>
                            <img src="{{ $movie->getFirstMediaUrl('poster') }}"
                                 alt="{{ $movie->title }}"
                                 class="img-fluid img-thumbnail"
                                 width="70">
                        </td>
                        <td>
                            {{ $movie->title }}
                            <small class="text-muted d-block">{{ $movie->getTranslation('title', 'en') }}</small>
                        </td>
                        <td>
                            @if ($movie->status === \App\Enums\MovieStatus::SHOW)
                                <span class="badge bg-success">{{ __('Show (Visible)') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('Hide (Hidden)') }}</span>
                            @endif
                        </td>
                        <td>{{ $movie->release_year }}</td>
                        <td>
                            <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-sm btn-warning">
                                {{ __('Edit') }}
                            </a>

                            <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('{{ __("Are you sure you want to delete this movie?") }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">{{ __('No movies found.') }}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($movies->hasPages())
            <div class="card-footer">
                {{ $movies->links() }}
            </div>
        @endif
    </div>
@endsection
