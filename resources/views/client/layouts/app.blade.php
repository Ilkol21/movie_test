<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movie App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #000; color: #fff; }
        .movie-card { background-color: #121212; border: none; }
        .movie-card img { aspect-ratio: 2 / 3; object-fit: cover; }
        .navbar { background-color: #000 !important; }
        .pagination { justify-content: center; }
        .pagination .page-link { background-color: #222; border-color: #444; color: #fff; }
        .pagination .page-item.active .page-link { background-color: #fc0; border-color: #fc0; color: #000; }
        .pagination .page-item.disabled .page-link { background-color: #111; border-color: #333; color: #555; }
        .movie-detail-img { max-width: 300px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary">
    <div class="container">
        <a class="navbar-brand fs-2 fw-bold" href="{{ route('home') }}">MOVIE APP</a>

        <div class="d-flex">
            <ul class="navbar-nav ms-auto flex-row">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <li class="nav-item">
                        <a rel="alternate"
                           hreflang="{{ $localeCode }}"
                           href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                           class="nav-link @if(app()->getLocale() == $localeCode) fw-bold text-white @else text-muted @endif">
                            {{ $properties['native'] }}
                        </a>
                    </li>
                    @if (!$loop->last)
                        <li class="nav-item"><span class="nav-link text-muted">/</span></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">
    @yield('content')
</main>

<footer class="text-center text-muted py-4 mt-5 border-top border-secondary">
    Movie App &copy; {{ date('Y') }}
</footer>

</body>
</html>
