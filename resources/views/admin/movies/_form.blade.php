@props(['movie' => null, 'persons' => [], 'tags' => []])
@php $isEdit = $movie !== null; @endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
    </div>
@endif

<div class="d-flex justify-content-end mb-2">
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

<ul class="nav nav-tabs" id="localeTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="uk-tab" data-bs-toggle="tab" data-bs-target="#uk-tab-pane" type="button" role="tab" aria-controls="uk-tab-pane" aria-selected="true">
            {{ __('Ukrainian (UK)') }}
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="en-tab" data-bs-toggle="tab" data-bs-target="#en-tab-pane" type="button" role="tab" aria-controls="en-tab-pane" aria-selected="false">
            {{ __('English (EN)') }}
        </button>
    </li>
</ul>

<div class="tab-content pt-3" id="localeTabsContent">

    <div class="tab-pane fade show active" id="uk-tab-pane" role="tabpanel" aria-labelledby="uk-tab" tabindex="0">
        <div class="mb-3">
            <label for="title_uk" class="form-label">{{ __('Title (UK)') }}</label>
            <input type="text" class="form-control" id="title_uk" name="title[uk]" value="{{ old('title.uk', $isEdit ? $movie->getTranslation('title', 'uk') : '') }}">
        </div>
        <div class="mb-3">
            <label for="description_uk" class="form-label">{{ __('Description (UK)') }}</label>
            <textarea class="form-control" id="description_uk" name="description[uk]" rows="5">{{ old('description.uk', $isEdit ? $movie->getTranslation('description', 'uk') : '') }}</textarea>
        </div>
    </div>

    <div class="tab-pane fade" id="en-tab-pane" role="tabpanel" aria-labelledby="en-tab" tabindex="0">
        <div class="mb-3">
            <label for="title_en" class="form-label">{{ __('Title (EN)') }}</label>
            <input type="text" class="form-control" id="title_en" name="title[en]" value="{{ old('title.en', $isEdit ? $movie->getTranslation('title', 'en') : '') }}">
        </div>
        <div class="mb-3">
            <label for="description_en" class="form-label">{{ __('Description (EN)') }}</label>
            <textarea class="form-control" id="description_en" name="description[en]" rows="5">{{ old('description.en', $isEdit ? $movie->getTranslation('description', 'en') : '') }}</textarea>
        </div>
    </div>
</div>

<hr>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="status" class="form-label">{{ __('Status') }}</label>
            <select class="form-select" id="status" name="status">
                <option value="hide" @selected(old('status', $isEdit ? $movie->status->value : 'hide') == 'hide')>{{ __('Hide (Hidden)') }}</option>
                <option value="show" @selected(old('status', $isEdit ? $movie->status->value : '') == 'show')>{{ __('Show (Visible)') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="release_year" class="form-label">{{ __('Release Year') }}</label>
            <input type="number" class="form-control" id="release_year" name="release_year" value="{{ old('release_year', $isEdit ? $movie->release_year : date('Y')) }}" min="1888" max="{{ date('Y') + 1 }}">
        </div>
    </div>
</div>
<div class="mb-3">
    <label for="youtube_trailer_id" class="form-label">{{ __('YouTube Trailer ID') }}</label>
    <input type="text" class="form-control" id="youtube_trailer_id" name="youtube_trailer_id" placeholder="{{ __('e.g.') }} g3J4Gix8TfM" value="{{ old('youtube_trailer_id', $isEdit ? $movie->youtube_trailer_id : '') }}">
</div>
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="start_datetime" class="form-label">{{ __('Start Datetime') }}</label>
            <input type="datetime-local" class="form-control" id="start_datetime" name="start_datetime" value="{{ old('start_datetime', $isEdit && $movie->start_datetime ? $movie->start_datetime->format('Y-m-d\TH:i') : '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="end_datetime" class="form-label">{{ __('End Datetime') }}</label>
            <input type="datetime-local" class="form-control" id="end_datetime" name="end_datetime" value="{{ old('end_datetime', $isEdit && $movie->end_datetime ? $movie->end_datetime->format('Y-m-d\TH:i') : '') }}">
        </div>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="poster" class="form-label">{{ __('Poster') }}</label>
            <input class="form-control" type="file" id="poster" name="poster" accept="image/*">
            @if ($isEdit && $movie->getFirstMedia('poster'))
                <img src="{{ $movie->getFirstMediaUrl('poster') }}" alt="Poster" class="img-thumbnail mt-2" width="150">
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="screenshots" class="form-label">{{ __('Screenshots (multiple)') }}</label>
            <input class="form-control" type="file" id="screenshots" name="screenshots[]" accept="image/*" multiple>
            @if ($isEdit && $movie->hasMedia('screenshots'))
                <div class="mt-2 d-flex flex-wrap gap-2">
                    @foreach($movie->getMedia('screenshots') as $media)
                        <img src="{{ $media->getUrl() }}" alt="Screenshot" class="img-thumbnail" width="100">
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
<hr>
<div class="mb-3">
    <label for="tags" class="form-label">{{ __('Tags') }}</label>
    <select class="form-select" id="tags" name="tags[]" multiple size="8">
        @php
            $selectedTags = old('tags', $isEdit ? $movie->tags->pluck('id')->all() : []);
        @endphp
        @foreach($tags as $tag)
            <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags))>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">{{ __("Cast (Director, Writer, Actor...)") }}</label>
    <div id="cast-wrapper">
        @php
            $selectedCast = old('cast', $isEdit ? $movie->cast->map(fn($person) => ['person_id' => $person->id, 'role_type' => $person->pivot->role_type])->all() : []);
            $castRows = max(5, count($selectedCast));
        @endphp

        @for ($i = 0; $i < $castRows; $i++)
            @php
                $castItem = $selectedCast[$i] ?? ['person_id' => '', 'role_type' => ''];
            @endphp
            <div class="input-group mb-2">
                <select class="form-select" name="cast[{{ $i }}][person_id]">
                    <option value="">{{ __("Select Person...") }}</option>
                    @foreach($persons as $person)
                        <option value="{{ $person->id }}" @selected(old("cast.$i.person_id", $castItem['person_id']) == $person->id)>
                            {{ $person->name }}
                        </option>
                    @endforeach
                </select>
                <select class="form-select" name="cast[{{ $i }}][role_type]">
                    <option value="">{{ __("Select Role...") }}</option>
                    <option value="director" @selected(old("cast.$i.role_type", $castItem['role_type']) == 'director')>{{ __("Director") }}</option>
                    <option value="writer" @selected(old("cast.$i.role_type", $castItem['role_type']) == 'writer')>{{ __("Writer") }}</option>
                    <option value="actor" @selected(old("cast.$i.role_type", $castItem['role_type']) == 'actor')>{{ __("Actor") }}</option>
                    <option value="composer" @selected(old("cast.$i.role_type", $castItem['role_type']) == 'composer')>{{ __("Composer") }}</option>
                </select>
            </div>
        @endfor
    </div>
</div>
