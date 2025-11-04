@props(['person' => null, 'tags' => []])
@php $isEdit = $person !== null; @endphp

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
        <button class="nav-link active" id="uk-tab" data-bs-toggle="tab" data-bs-target="#uk-tab-pane" type="button">{{ __('Ukrainian (UK)') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="en-tab" data-bs-toggle="tab" data-bs-target="#en-tab-pane" type="button">{{ __('English (EN)') }}</button>
    </li>
</ul>

<div class="tab-content pt-3" id="localeTabsContent">
    <div class="tab-pane fade show active" id="uk-tab-pane" role="tabpanel">
        <div class="mb-3">
            <label for="name_uk" class="form-label">{{ __("Name (UK)") }}</label>
            <input type="text" class="form-control" id="name_uk" name="name[uk]"
                   value="{{ old('name.uk', $isEdit ? $person->getTranslation('name', 'uk') : '') }}">
        </div>
    </div>
    <div class="tab-pane fade" id="en-tab-pane" role="tabpanel">
        <div class="mb-3">
            <label for="name_en" class="form-label">{{ __("Name (EN)") }}</label>
            <input type="text" class="form-control" id="name_en" name="name[en]"
                   value="{{ old('name.en', $isEdit ? $person->getTranslation('name', 'en') : '') }}">
        </div>
    </div>
</div>
<hr>
<div class="mb-3">
    <label for="photo" class="form-label">{{ __("Photo") }}</label>
    <input class="form-control" type="file" id="photo" name="photo" accept="image/*">
    @if ($isEdit && $person->getFirstMedia('photo'))
        <img src="{{ $person->getFirstMediaUrl('photo') }}" alt="Photo" class="img-thumbnail mt-2" width="150">
    @endif
</div>
<hr>
<div class="mb-3">
    <label for="tags" class="form-label">{{ __("Tags") }}</label>
    <select class="form-select" id="tags" name="tags[]" multiple size="8">
        @php
            $selectedTags = old('tags', $isEdit ? $person->tags->pluck('id')->all() : []);
        @endphp
        @foreach($tags as $tag)
            <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags))>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
</div>
