@extends('layouts.app')

@section('content')
<div class="hero">
    <div><p class="muted" style="margin:0 0 8px">Good to see you, {{ data_get(session('cms_user'), 'Name', 'Administrator') }}</p><h1>Dashboard overview</h1><p class="muted" style="margin:0">Monitor your TrackX music catalog and listener community.</p></div>
    <div class="{{ $reachable ? 'ok' : 'warning' }}">{{ $reachable ? '● API connected' : '● API unavailable' }}</div>
</div>

<div class="grid">@foreach($counts as $label => $count)<div class="card stat-card"><div style="display:flex;justify-content:space-between"><span class="stat-label">{{ $label }}</span><span class="stat-icon">{{ match($label) { 'Tracks' => '♫', 'Artists' => '♬', 'Albums' => '▣', 'Genres' => '◈', default => '◎' } }}</span></div><div class="count">{{ number_format($count) }}</div><span class="muted">Total records</span></div>@endforeach</div>

<div class="chart-grid">
    <section class="card chart-card"><h2 style="margin-top:0">Catalog distribution</h2><p class="muted">Tracks, artists, albums, and genres in your library.</p><div class="chart-wrap"><canvas id="catalogChart"></canvas></div></section>
    <section class="card chart-card"><h2 style="margin-top:0">Community snapshot</h2><p class="muted">App users compared with catalog entities.</p><div class="chart-wrap"><canvas id="communityChart"></canvas></div></section>
</div>

<section class="card" style="margin-top:18px"><div style="display:flex;justify-content:space-between;align-items:center"><div><h2 style="margin:0 0 6px">Recently added</h2><p class="muted" style="margin:0">Latest records from the main catalog categories.</p></div><a class="button" href="{{ route('resources.index', 'musics') }}">Manage library</a></div>
<table style="margin-top:16px"><thead><tr><th>Category</th><th>Name</th><th>Status</th></tr></thead><tbody>@foreach(['Musics' => 'musics', 'Artists' => 'artists', 'Albums' => 'albums', 'Genres' => 'genres'] as $category => $key) @foreach(collect($collections[$category])->take(2) as $item)<tr><td>{{ $category }}</td><td>{{ data_get($item, 'Name', '—') }}</td><td class="{{ data_get($item, 'IsDeleted') ? 'warning' : 'ok' }}">{{ data_get($item, 'IsDeleted') ? 'Deleted' : 'Active' }}</td></tr>@endforeach @endforeach</tbody></table></section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const labels = @json($chartLabels), values = @json($chartValues);
const colors = ['#38bdf8', '#a78bfa', '#34d399', '#fbbf24', '#fb7185'];
new Chart(document.getElementById('catalogChart'), { type:'bar', data:{labels:labels.slice(0,4), datasets:[{data:values.slice(0,4), backgroundColor:colors.slice(0,4), borderRadius:7, borderSkipped:false}]}, options:{responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true, ticks:{precision:0, color:'#94a3b8'}, grid:{color:'rgba(148,163,184,.12)'}}, x:{ticks:{color:'#cbd5e1'}, grid:{display:false}}}}});
new Chart(document.getElementById('communityChart'), { type:'doughnut', data:{labels:labels, datasets:[{data:values, backgroundColor:colors, borderColor:'#1e293b', borderWidth:4}]}, options:{responsive:true, maintainAspectRatio:false, cutout:'66%', plugins:{legend:{position:'bottom', labels:{color:'#cbd5e1', padding:14, usePointStyle:true}}}}});
</script>
@endpush
