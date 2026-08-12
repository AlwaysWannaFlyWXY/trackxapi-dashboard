@extends('layouts.app')
@section('content')
    <h1>
        {{ $editing ? 'Edit' : 'Add' }} {{ $definition['title'] }}</h1>
    <div class="card" style="max-width:720px">
        <form method="post"
            action="{{ $editing ? route('resources.update', [$resource, data_get($item, $definition['key'] ?? 'Id')]) : route('resources.store', $resource) }}">
            @csrf @if ($editing)
                @method('patch')
            @endif
            @foreach ($definition['fields'] as $field => $type)
                <label>{{ $field }}</label>
                @if ($type === 'boolean')
                    <input type="hidden" name="{{ $field }}" value="0"><input style="width:auto" type="checkbox"
                        name="{{ $field }}" value="1" @checked(old($field, data_get($item, $field)))>
                @elseif($type === 'textarea' || $type === 'json')
                    <textarea name="{{ $field }}">{{ old($field, $type === 'json' ? json_encode(data_get($item, $field, [])) : data_get($item, $field)) }}</textarea>
                @elseif(str_starts_with($type, 'select:'))
                    <select name="{{ $field }}">
                        <option value="">Select a value</option>
                        @foreach (explode(',', substr($type, 7)) as $option)
                            <option value="{{ $option }}" @selected(old($field, data_get($item, $field)) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                @else<input type="{{ $type }}" name="{{ $field }}"
                        value="{{ old($field, $type === 'password' ? '' : data_get($item, $field)) }}"
                        @if (!$editing && $field === 'Password') required @endif>
                @endif
            @endforeach
            <div class="actions" style="margin-top:20px"><button
                    type="submit">{{ $editing ? 'Save changes' : 'Create record' }}</button><a class="button danger"
                    href="{{ route('resources.index', $resource) }}">Cancel</a></div>
        </form>
    </div>
@endsection
