@extends('admin.layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('Persons') }}</h1>
        <a href="{{ route('admin.persons.create') }}" class="btn btn-primary">{{ __('Add New Person') }}</a>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                <tr>
                    <th style="width: 80px;">{{ __('Photo') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th style="width: 200px;">{{ __('Actions') }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($persons as $person)
                    <tr>
                        <td>
                            <img src="{{ $person->getFirstMediaUrl('photo') }}" alt="{{ $person->name }}" class="img-fluid img-thumbnail" width="70">
                        </td>
                        <td>
                            {{ $person->name }}
                            <small class="text-muted d-block">{{ $person->getTranslation('name', 'en') }}</small>
                        </td>
                        <td>
                            <a href="{{ route('admin.persons.edit', $person) }}" class="btn btn-sm btn-warning">{{ __('Edit') }}</a>
                            <form action="{{ route('admin.persons.destroy', $person) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __("Are you sure?") }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center">{{ __('No persons found.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($persons->hasPages())
            <div class="card-footer">{{ $persons->links() }}</div>
        @endif
    </div>
@endsection
