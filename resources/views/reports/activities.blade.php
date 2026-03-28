@extends('layouts.app')

@section('title', 'Activity Report')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('reports.index') }}">Reports</a><span class="separator">/</span>
    <span class="current">Activities</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-chart-line"></i> Activity Report</h1>
        <div class="page-header-actions">
            <form method="GET" action="{{ route('reports.activities') }}" class="d-flex align-center gap-1">
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" style="width:auto;">
                <span class="text-secondary">to</span>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" style="width:auto;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-sync"></i> Update</button>
            </form>
        </div>
    </div>

    <!-- Task Completion Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Total Tasks Created</h3><div class="stat-card-value">{{ $taskCompletion['total'] }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-tasks"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Tasks Completed</h3><div class="stat-card-value">{{ $taskCompletion['completed'] }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-check-circle"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Completion Rate</h3>
                <div class="stat-card-value">
                    {{ $taskCompletion['total'] > 0 ? round(($taskCompletion['completed'] / $taskCompletion['total']) * 100, 1) : 0 }}%
                </div>
            </div>
            <div class="stat-card-icon icon-info"><i class="fas fa-percentage"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Currently Overdue</h3><div class="stat-card-value">{{ $taskCompletion['overdue'] }}</div></div>
            <div class="stat-card-icon icon-danger"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="dashboard-grid">
        <!-- Daily Activity Chart -->
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-area text-primary"></i> Daily Activity</h3></div>
            <div class="card-body"><canvas id="dailyActivityChart" height="300"></canvas></div>
        </div>

        <!-- Activity by Type -->
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-pie text-info"></i> Activity by Type</h3></div>
            <div class="card-body"><canvas id="activityTypeChart" height="300"></canvas></div>
        </div>
    </div>

    <!-- Activity by User -->
    <div class="card mb-3">
        <div class="card-header"><h3><i class="fas fa-users text-success"></i> Activity by User</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead><tr><th>User</th><th>Activities</th><th>Share</th><th>Activity Bar</th></tr></thead>
                    <tbody>
                        @foreach($activityByUser as $userActivity)
                            @php $maxCount = $activityByUser->max('count'); $pct = $maxCount > 0 ? round(($userActivity->count / $maxCount) * 100) : 0; @endphp
                            <tr>
                                <td>
                                    <div class="table-avatar">
                                        <img src="{{ $userActivity->user?->avatar_url }}" alt="">
                                        <span class="table-avatar-name">{{ $userActivity->user?->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td><strong>{{ $userActivity->count }}</strong></td>
                                <td>{{ $activityByUser->sum('count') > 0 ? round(($userActivity->count / $activityByUser->sum('count')) * 100, 1) : 0 }}%</td>
                                <td>
                                    <div class="activity-bar-wrapper">
                                        <div class="activity-bar" style="width: {{ $pct }}%;"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Activity Types Breakdown -->
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-list text-warning"></i> Activity Types Breakdown</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead><tr><th>Type</th><th>Count</th><th>Percentage</th></tr></thead>
                    <tbody>
                        @php $totalActivities = $activityByType->sum('count'); @endphp
                        @foreach($activityByType as $typeActivity)
                            @php $typePct = $totalActivities > 0 ? round(($typeActivity->count / $totalActivities) * 100, 1) : 0; @endphp
                            <tr>
                                <td><strong>{{ ucwords(str_replace('_', ' ', $typeActivity->type)) }}</strong></td>
                                <td>{{ $typeActivity->count }}</td>
                                <td>
                                    <div class="d-flex align-center gap-1">
                                        <div class="prob-bar" style="width:120px;"><div class="prob-fill" style="width:{{ $typePct }}%;"></div></div>
                                        <span class="text-sm">{{ $typePct }}%</span>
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
    .prob-fill{height:100%;border-radius:3px;background:var(--primary)}
    .activity-bar-wrapper{width:200px;height:8px;background:var(--gray-200);border-radius:4px;overflow:hidden}
    .activity-bar{height:100%;background:linear-gradient(90deg,var(--primary),var(--primary-light));border-radius:4px;transition:width .5s ease}
    @media(max-width:1024px){.dashboard-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    const dailyData=@json($dailyActivity);
    const typeData=@json($activityByType);
    const colors=['#4F46E5','#10B981','#F59E0B','#EF4444','#3B82F6','#8B5CF6','#EC4899','#06B6D4','#F97316','#6B7280'];

    new Chart(document.getElementById('dailyActivityChart').getContext('2d'),{
        type:'line',
        data:{
            labels:dailyData.map(d=>{const dt=new Date(d.date);return dt.toLocaleDateString('en-US',{month:'short',day:'numeric'})}),
            datasets:[{label:'Activities',data:dailyData.map(d=>d.count),borderColor:'#4F46E5',backgroundColor:'rgba(79,70,229,0.1)',fill:true,tension:.4,pointRadius:2,pointHoverRadius:5}]
        },
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}},x:{grid:{display:false},ticks:{maxTicksLimit:15}}}}
    });

    new Chart(document.getElementById('activityTypeChart').getContext('2d'),{
        type:'doughnut',
        data:{
            labels:typeData.map(t=>t.type.replace('_',' ').replace(/\b\w/g,l=>l.toUpperCase())),
            datasets:[{data:typeData.map(t=>t.count),backgroundColor:colors.slice(0,typeData.length),borderWidth:0,hoverOffset:6}]
        },
        options:{responsive:true,maintainAspectRatio:false,cutout:'60%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true,padding:8,font:{size:11}}}}}
    });
});
</script>
@endpush