@extends('admin.layouts.app')

@section('content')
    <h1>{{ __('Manage Tags') }}</h1>

    <div class="d-flex justify-content-end mb-3">
        <div class="btn-group btn-group-sm" role="group" aria-label="Locale switch">
            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                <a class="btn btn-outline-secondary @if(app()->getLocale() === $localeCode) active @endif"
                   rel="alternate" hreflang="{{ $localeCode }}"
                   href="{{ LaravelLocalization::getLocalizedURL($localeCode, url()->current(), request()->query(), true) }}">
                    {{ $properties['native'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>{{ __('Add New Tag') }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.tags.store') }}" method="POST">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="name_uk" class="form-label">{{ __("Name (UK)") }}</label>
                            <input type="text" class="form-control" id="name_uk" name="name[uk]" value="{{ old('name.uk') }}">
                        </div>
                        <div class="mb-3">
                            <label for="name_en" class="form-label">{{ __("Name (EN)") }}</label>
                            <input type="text" class="form-control" id="name_en" name="name[en]" value="{{ old('name.en') }}">
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">{{ __("Slug (optional)") }}</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug') }}">
                            <small class="form-text">{{ __("Leave empty to auto-generate.") }}</small>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __("Create") }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>{{ __("Existing Tags") }}</h4>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>{{ __("Name (UK / EN)") }}</th>
                            <th>{{ __("Slug") }}</th>
                            <th>{{ __("Usage") }}</th>
                            <th style="width: 100px;">{{ __("Actions") }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($tags as $tag)
                            <tr>
                                <td>
                                    {{ $tag->getTranslation('name', 'uk') }}
                                    <small class="text-muted d-block">{{ $tag->getTranslation('name', 'en') }}</small>
                                </td>
                                <td>{{ $tag->slug }}</td>
                                <td>
                                    {{ ($tag->movies_count ?? 0) + ($tag->persons_count ?? 0) }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('{{ __("Are you sure?") }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">{{ __("Delete") }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">{{ __("No tags found.") }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($tags->hasPages())
                    <div class="card-footer">{{ $tags->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
