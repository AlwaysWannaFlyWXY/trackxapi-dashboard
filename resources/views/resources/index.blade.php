@extends('layouts.app')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <h1>{{ $definition['title'] }}</h1>
            <p class="muted">Manage records through TrackX API.</p>
        </div><a class="button" href="{{ route('resources.create', $resource) }}">Add record</a>
    </div>
    <div class="card" style="overflow:auto">
        <table>
            <thead>
                <tr>
                    @foreach (array_keys($definition['fields']) as $field)
                        <th>{{ $field }}</th>
                    @endforeach
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        @foreach ($definition['fields'] as $field => $type)
                            <td>
                                @if (in_array($field, $definition['secret'] ?? [], true))
                                    ••••••••
                                @elseif(is_array(data_get($item, $field)))
                                    {{ json_encode(data_get($item, $field)) }}@else{{ data_get($item, $field, '—') }}
                                @endif
                            </td>
                        @endforeach
                        <td>
                            <div class="actions"><a class="button small"
                                    href="{{ route('resources.edit', [$resource, data_get($item, $definition['key'] ?? 'Id')]) }}">Edit</a>
                                <form method="post"
                                    action="{{ route('resources.destroy', [$resource, data_get($item, $definition['key'] ?? 'Id')]) }}">
                                    @csrf @method('delete')<button class="danger small"
                                        onclick="return confirm('Delete this record?')">Delete</button></form>
                            </div>
                        </td>
                    </tr>
                @empty<tr>
                        <td colspan="{{ count($definition['fields']) + 1 }}" class="muted">No records returned.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
