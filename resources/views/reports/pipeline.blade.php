@extends('layouts.app')

@section('title', 'Pipeline Report')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('reports.index') }}">Reports</a><span class="separator">/</span>
    <span class="current">Pipeline</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-funnel-dollar"></i> Pipeline Report</h1>
    </div>

    <!-- Summary -->
    <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Pipeline Value</h3><div class="stat-card-value">{{ format_currency($summary['total_pipeline_value']) }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-funnel-dollar"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Weighted Value</h3><div class="stat-card-value">{{ format_currency($summary['weighted_pipeline']) }}</div></div>
            <div class="stat-card-icon icon-purple"><i class="fas fa-balance-scale"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Open Deals</h3><div class="stat-card-value">{{ $summary['total_open_deals'] }}</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-handshake"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Closing This Month</h3><div class="stat-card-value">{{ format_currency($summary['closing_value_this_month']) }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-calendar-check"></i></div>
        </div>
    </div>

    <!-- Pipeline by Stage -->
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-bar text-primary"></i> Pipeline by Stage</h3></div>
            <div class="card-body"><canvas id="pipelineStageChart" height="300"></canvas></div>
        </div>
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-pie text-info"></i> Value Distribution</h3></div>
            <div class="card-body"><canvas id="pipelineValueChart" height="300"></canvas></div>
        </div>
    </div>

    <!-- Stage Breakdown Table -->
    <div class="card mb-3">
        <div class="card-header"><h3><i class="fas fa-layer-group"></i> Stage Breakdown</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead><tr><th>Stage</th><th>Deals</th><th>Total Value</th><th>Avg Value</th><th>Weighted Value</th><th>Share</th></tr></thead>
                    <tbody>
                        @foreach($pipelineByStage as $stage)
                            @php $totalVal = $pipelineByStage->sum('total_value'); $share = $totalVal > 0 ? round(($stage->total_value / $totalVal) * 100, 1) : 0; @endphp
                            <tr>
                                <td><span class="badge" style="background:{{ get_stage_color($stage->stage) }}20;color:{{ get_stage_color($stage->stage) }};">{{ ucwords(str_replace('_',' ',$stage->stage)) }}</span></td>
                                <td><strong>{{ $stage->count }}</strong></td>
                                <td><strong>{{ format_currency($stage->total_value) }}</strong></td>
                                <td>{{ format_currency($stage->avg_value) }}</td>
                                <td>{{ format_currency($stage->weighted_value) }}</td>
                                <td>
                                    <div class="d-flex align-center gap-1">
                                        <div class="prob-bar" style="width:80px;"><div class="prob-fill" style="width:{{ $share }}%;background:{{ get_stage_color($stage->stage) }};"></div></div>
                                        <span class="text-sm">{{ $share }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pipeline by Owner -->
    <div class="card mb-3">
        <div class="card-header"><h3><i class="fas fa-users text-success"></i> Pipeline by Owner</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead><tr><th>Owner</th><th>Deals</th><th>Pipeline Value</th><th>Share</th></tr></thead>
                    <tbody>
                        @foreach($pipelineByOwner as $owner)
                            @php $totalOwnerVal = $pipelineByOwner->sum('total_value'); $ownerShare = $totalOwnerVal > 0 ? round(($owner->total_value / $totalOwnerVal) * 100, 1) : 0; @endphp
                            <tr>
                                <td><div class="table-avatar"><img src="{{ $owner->assignee?->avatar_url }}" alt=""><span class="table-avatar-name">{{ $owner->assignee?->name ?? 'Unassigned' }}</span></div></td>
                                <td><strong>{{ $owner->count }}</strong></td>
                                <td><strong class="text-success">{{ format_currency($owner->total_value) }}</strong></td>
                                <td>
                                    <div class="d-flex align-center gap-1">
                                        <div class="prob-bar" style="width:100px;"><div class="prob-fill" style="width:{{ $ownerShare }}%;"></div></div>
                                        <span class="text-sm">{{ $ownerShare }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Overdue & Stale Deals -->
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-exclamation-triangle text-danger"></i> Overdue Deals ({{ $overdueDeals->count() }})</h3></div>
            <div class="card-body p-0">
                @forelse($overdueDeals->take(10) as $deal)
                    <div class="deal-item">
                        <div class="deal-info">
                            <a href="{{ route('deals.show',$deal) }}" class="deal-title">{{ Str::limit($deal->title,30) }}</a>
                            <div class="deal-meta text-danger">
                                <span>Expected: {{ $deal->expected_close_date->format('M d, Y') }}</span>
                                <span>({{ $deal->expected_close_date->diffInDays(now()) }} days overdue)</span>
                            </div>
                        </div>
                        <span class="deal-value">{{ $deal->formatted_value }}</span>
                    </div>
                @empty
                    <div class="empty-state" style="padding:30px;"><i class="fas fa-check-circle text-success"></i><p>No overdue deals!</p></div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3><i class="fas fa-clock text-warning"></i> Stale Deals ({{ $staleDeals->count() }})</h3></div>
            <div class="card-body p-0">
                @forelse($staleDeals->take(10) as $deal)
                    <div class="deal-item">
                        <div class="deal-info">
                            <a href="{{ route('deals.show',$deal) }}" class="deal-title">{{ Str::limit($deal->title,30) }}</a>
                            <div class="deal-meta text-warning">
                                <span>Last updated {{ $deal->updated_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                        <span class="deal-value">{{ $deal->formatted_value }}</span>
                    </div>
                @empty
                    <div class="empty-state" style="padding:30px;"><i class="fas fa-check-circle text-success"></i><p>No stale deals!</p></div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .dashboard-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
    .prob-bar{height:6px;background:var(--gray-200);border-radius:3px;overflow:hidden}
    .prob-fill{height:100%;border-radius:3px;background:var(--primary)}
    .deal-item{display:flex;align-items:center;justify-content:space-between;padding:14px 22px;border-bottom:1px solid var(--border-light)}
    .deal-item:last-child{border-bottom:none}
    .deal-title{font-weight:500;font-size:.9rem;color:var(--text-primary);display:block;margin-bottom:4px}
    .deal-title:hover{color:var(--primary)}
    .deal-meta{display:flex;gap:8px;font-size:.75rem}
    .deal-value{font-weight:700;font-size:1rem;color:var(--text-primary)}
    @media(max-width:1024px){.dashboard-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const stageData = @json($pipelineByStage);
    const stageLabels = stageData.map(s=>s.stage.replace('_',' ').replace(/\b\w/g,l=>l.toUpperCase()));
    const stageCounts = stageData.map(s=>s.count);
    const stageValues = stageData.map(s=>parseFloat(s.total_value));
    const stageColors = stageData.map(s=>{
        const map={prospecting:'#6366F1',qualification:'#F59E0B',proposal:'#3B82F6',negotiation:'#8B5CF6'};
        return map[s.stage]||'#6B7280';
    });

    new Chart(document.getElementById('pipelineStageChart').getContext('2d'),{
        type:'bar',data:{labels:stageLabels,datasets:[{label:'Deals',data:stageCounts,backgroundColor:stageColors.map(c=>c+'40'),borderColor:stageColors,borderWidth:2,borderRadius:6}]},
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}},x:{grid:{display:false}}}}
    });

    new Chart(document.getElementById('pipelineValueChart').getContext('2d'),{
        type:'doughnut',data:{labels:stageLabels,datasets:[{data:stageValues,backgroundColor:stageColors,borderWidth:0,hoverOffset:6}]},
        options:{responsive:true,maintainAspectRatio:false,cutout:'60%',plugins:{legend:{position:'bottom',labels:{padding:10,usePointStyle:true}}}}
    });
});
</script>
@endpush
