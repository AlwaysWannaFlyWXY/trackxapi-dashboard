@extends('layouts.app')
@section('content')
<h1>Library overview</h1>
<p class="{{ $reachable ? 'ok' : 'warning' }}">{{ $reachable ? 'TrackX API connected' : 'TrackX API is unreachable — check TRACKX_API_URL.' }}</p>
<div class="grid">@foreach($counts as $resource => $count)<div class="card"><span class="muted">{{ $resource }}</span><div class="count">{{ $count }}</div><span class="muted">recent items loaded</span></div>@endforeach</div>
<p style="margin-top:20px"><a class="button" href="{{ route('resources.index', 'musics') }}">Manage library</a></p>
@foreach($collections as $resource => $items)
<section class="card" style="margin-top:20px"><h2>{{ $resource }}</h2>
<table><thead><tr><th>Name</th><th>Created</th><th>Status</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ data_get($item, 'Name', '—') }}</td><td>{{ data_get($item, 'CreatedAt', '—') }}</td><td>{{ data_get($item, 'IsDeleted') ? 'Deleted' : 'Active' }}</td></tr>
@empty<tr><td colspan="3" class="muted">No records returned.</td></tr>@endforelse
</tbody></table></section>
@endforeach
@endsection
