@extends('layouts.app')

@section('title', 'Lead Report')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('reports.index') }}">Reports</a><span class="separator">/</span>
    <span class="current">Leads</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-fire"></i> Lead Report</h1>
        <div class="page-header-actions">
            <form method="GET" action="{{ route('reports.leads') }}" class="d-flex align-center gap-1">
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" style="width:auto;">
                <span class="text-secondary">to</span>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" style="width:auto;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-sync"></i> Update</button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card"><div class="stat-card-info"><h3>Total Leads</h3><div class="stat-card-value">{{ $summary['total_leads'] }}</div></div><div class="stat-card-icon icon-primary"><i class="fas fa-fire"></i></div></div>
        <div class="stat-card"><div class="stat-card-info"><h3>Converted</h3><div class="stat-card-value">{{ $summary['converted'] }}</div></div><div class="stat-card-icon icon-success"><i class="fas fa-check-circle"></i></div></div>
        <div class="stat-card"><div class="stat-card-info"><h3>Conversion Rate</h3><div class="stat-card-value">{{ $summary['conversion_rate'] }}%</div></div><div class="stat-card-icon icon-info"><i class="fas fa-percentage"></i></div></div>
        <div class="stat-card"><div class="stat-card-info"><h3>Avg Score</h3><div class="stat-card-value">{{ $summary['avg_score'] }}</div></div><div class="stat-card-icon icon-warning"><i class="fas fa-chart-line"></i></div></div>
        <div class="stat-card"><div class="stat-card-info"><h3>Pipeline Value</h3><div class="stat-card-value">{{ format_currency($summary['total_estimated_value']) }}</div></div><div class="stat-card-icon icon-purple"><i class="fas fa-dollar-sign"></i></div></div>
    </div>

    <!-- Charts -->
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-pie text-warning"></i> Leads by Source</h3></div>
            <div class="card-body"><canvas id="leadSourceChart" height="300"></canvas></div>
        </div>
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-bar text-info"></i> Leads by Status</h3></div>
            <div class="card-body"><canvas id="leadStatusChart" height="300"></canvas></div>
        </div>
    </div>

    <!-- Monthly Trend -->
    <div class="card mb-3">
        <div class="card-header"><h3><i class="fas fa-chart-line text-primary"></i> Monthly Lead Trend</h3></div>
        <div class="card-body"><canvas id="leadTrendChart" height="250"></canvas></div>
    </div>

    <!-- Conversion by Source -->
    <div class="card mb-3">
        <div class="card-header"><h3><i class="fas fa-exchange-alt text-success"></i> Conversion Rate by Source</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead><tr><th>Source</th><th>Total Leads</th><th>Converted</th><th>Conversion Rate</th><th>Performance</th></tr></thead>
                    <tbody>
                        @foreach($conversionBySource as $source)
                            <tr>
                                <td><strong>{{ ucwords(str_replace('_',' ',$source->source)) }}</strong></td>
                                <td>{{ $source->total }}</td>
                                <td><span class="text-success text-bold">{{ $source->converted }}</span></td>
                                <td><strong>{{ $source->conversion_rate }}%</strong></td>
                                <td>
                                    <div class="d-flex align-center gap-1">
                                        <div class="prob-bar" style="width:100px;"><div class="prob-fill" style="width:{{ $source->conversion_rate }}%;background:{{ $source->conversion_rate >= 20 ? 'var(--success)' : ($source->conversion_rate >= 10 ? 'var(--warning)' : 'var(--danger)') }};"></div></div>
                                        <span class="text-sm">{{ $source->conversion_rate }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .dashboard-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
    .prob-bar{height:6px;background:var(--gray-200);border-radius:3px;overflow:hidden}
    .prob-fill{height:100%;border-radius:3px}
    @media(max-width:1024px){.dashboard-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const sourceData=@json($leadsBySource);
    const statusData=@json($leadsByStatus);
    const trendData=@json($leadsByMonth);
    const colors=['#4F46E5','#10B981','#F59E0B','#EF4444','#3B82F6','#8B5CF6','#EC4899','#06B6D4','#F97316'];

    new Chart(document.getElementById('leadSourceChart').getContext('2d'),{
        type:'doughnut',
        data:{labels:sourceData.map(s=>s.source?s.source.replace('_',' ').replace(/\b\w/g,l=>l.toUpperCase()):'Unknown'),datasets:[{data:sourceData.map(s=>s.count),backgroundColor:colors,borderWidth:0}]},
        options:{responsive:true,maintainAspectRatio:false,cutout:'60%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true,padding:8}}}}
    });

    const statusColors={new:'#F59E0B',contacted:'#3B82F6',qualified:'#10B981',unqualified:'#6B7280',converted:'#8B5CF6',lost:'#EF4444'};
    new Chart(document.getElementById('leadStatusChart').getContext('2d'),{
        type:'bar',
        data:{labels:statusData.map(s=>s.status.charAt(0).toUpperCase()+s.status.slice(1)),datasets:[{label:'Leads',data:statusData.map(s=>s.count),backgroundColor:statusData.map(s=>(statusColors[s.status]||'#6B7280')+'40'),borderColor:statusData.map(s=>statusColors[s.status]||'#6B7280'),borderWidth:2,borderRadius:6}]},
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}},x:{grid:{display:false}}}}
    });

    const months=['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    new Chart(document.getElementById('leadTrendChart').getContext('2d'),{
        type:'line',
        data:{
            labels:trendData.map(d=>{const parts=d.month.split('-');return months[parseInt(parts[1])]+' '+parts[0]}),
            datasets:[
                {label:'Total',data:trendData.map(d=>d.total),borderColor:'#4F46E5',backgroundColor:'rgba(79,70,229,0.1)',fill:true,tension:.4,pointRadius:4},
                {label:'Converted',data:trendData.map(d=>d.converted),borderColor:'#10B981',backgroundColor:'rgba(16,185,129,0.1)',fill:true,tension:.4,pointRadius:4},
                {label:'Lost',data:trendData.map(d=>d.lost),borderColor:'#EF4444',backgroundColor:'rgba(239,68,68,0.1)',fill:true,tension:.4,pointRadius:4}
            ]
        },
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},scales:{y:{beginAtZero:true},x:{grid:{display:false}}}}
    });
});
</script>
@endpush