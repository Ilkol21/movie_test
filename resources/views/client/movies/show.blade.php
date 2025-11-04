@extends('client.layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $movie->getFirstMediaUrl('poster') }}" alt="{{ $movie->title }}" class="img-fluid rounded movie-detail-img">
        </div>
        <div class="col-md-8">
            <h1 class="display-4">{{ $movie->title }}</h1>
            <h3 class="text-muted">{{ $movie->release_year }}</h3>

            <p class="lead mt-4">{{ $movie->description }}</p>

            {{-- Теги --}}
            @if ($movie->tags->isNotEmpty())
                <div class="my-4">
                    @foreach($movie->tags as $tag)
                        <span class="badge bg-secondary fs-6">{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif

            <hr class="border-secondary">

            @if ($movie->cast->isNotEmpty())
                <h4>{{ __('Cast (Director, Writer, Actor...)') }}</h4>
                <ul>
                    @foreach($movie->cast->groupBy('pivot.role_type') as $role => $persons)
                        <li>
                            <strong class="text-capitalize">{{ __(ucfirst($role)) }}</strong>:
                            {{ $persons->pluck('name')->implode(', ') }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>


    @php
        $showTrailer = $movie->youtube_trailer_id &&
                       (! $movie->start_datetime || $movie->start_datetime->isPast()) &&
                       (! $movie->end_datetime || $movie->end_datetime->isFuture());
    @endphp

    @if($showTrailer)
        <div class="row mt-5">
            <div class="col">
                <h2>{{ __('Trailer') }}</h2>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/{{ $movie->youtube_trailer_id }}"
                            title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    @endif

    @if ($movie->hasMedia('screenshots'))
        <div class="row mt-5">
            <div class="col">
                <h2>{{ __('Screenshots (multiple)') }}</h2>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($movie->getMedia('screenshots') as $media)
                        <img src="{{ $media->getUrl() }}" alt="Screenshot" class="img-thumbnail" style="width: 250px;">
                    @endforeach
                </div>
            </div>
        </div>
    @endif

@endsection
