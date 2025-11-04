@extends('admin.layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('Edit Person') }}: {{ $person->name }}</h1>
        <a href="{{ route('admin.persons.index') }}" class="btn btn-secondary">{{ __('Back to list') }}</a>
    </div>
    <form action="{{ route('admin.persons.update', $person) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.persons._form', ['person' => $person, 'tags' => $tags])
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
        </div>
    </form>
@endsection
