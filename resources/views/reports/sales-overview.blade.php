@extends('layouts.app')

@section('title', 'Sales Overview Report')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('reports.index') }}">Reports</a>
    <span class="separator">/</span>
    <span class="current">Sales Overview</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-dollar-sign"></i> Sales Overview Report</h1>
        <div class="page-header-actions">
            <form method="GET" action="{{ route('reports.sales-overview') }}" class="d-flex align-center gap-1">
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" style="width:auto;">
                <span class="text-secondary">to</span>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" style="width:auto;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-sync"></i> Update</button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="stats-grid" style="grid-template-columns: repeat(6, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Total Revenue</h3><div class="stat-card-value">{{ format_currency($summary['total_revenue']) }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Deals Won</h3><div class="stat-card-value">{{ $summary['total_deals_won'] }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-trophy"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Deals Lost</h3><div class="stat-card-value">{{ $summary['total_deals_lost'] }}</div></div>
            <div class="stat-card-icon icon-danger"><i class="fas fa-times-circle"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Avg Deal Size</h3><div class="stat-card-value">{{ format_currency($summary['avg_deal_size']) }}</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-chart-bar"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Win Rate</h3><div class="stat-card-value">{{ $summary['win_rate'] }}%</div></div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-percentage"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Avg Sales Cycle</h3><div class="stat-card-value">{{ $summary['avg_sales_cycle'] }} days</div></div>
            <div class="stat-card-icon icon-purple"><i class="fas fa-clock"></i></div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="dashboard-grid">
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-line text-success"></i> Monthly Revenue</h3></div>
            <div class="card-body"><canvas id="monthlyRevenueChart" height="300"></canvas></div>
        </div>
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-chart-bar text-primary"></i> Deals Won vs Lost</h3></div>
            <div class="card-body"><canvas id="dealsWonLostChart" height="300"></canvas></div>
        </div>
    </div>

    <!-- Sales by Rep -->
    <div class="card mb-3">
        <div class="card-header"><h3><i class="fas fa-users text-info"></i> Sales by Representative</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr><th>Sales Rep</th><th>Deals Won</th><th>Total Revenue</th><th>Avg Deal</th><th>Performance</th></tr>
                    </thead>
                    <tbody>
                        @foreach($salesByRep as $rep)
                            <tr>
                                <td>
                                    <div class="table-avatar">
                                        <img src="{{ $rep->assignee?->avatar_url }}" alt="">
                                        <span class="table-avatar-name">{{ $rep->assignee?->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td><strong>{{ $rep->deals_count }}</strong></td>
                                <td><strong class="text-success">{{ format_currency($rep->total_value) }}</strong></td>
                                <td>{{ format_currency($rep->avg_value) }}</td>
                                <td>
                                    @php $maxVal = $salesByRep->max('total_value'); $pct = $maxVal > 0 ? ($rep->total_value / $maxVal * 100) : 0; @endphp
                                    <div class="d-flex align-center gap-1">
                                        <div class="prob-bar" style="width:100px;"><div class="prob-fill" style="width:{{ $pct }}%;background:var(--success);"></div></div>
                                        <span class="text-sm">{{ round($pct) }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Deals -->
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-star text-warning"></i> Top 10 Deals</h3></div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead><tr><th>#</th><th>Deal</th><th>Company</th><th>Contact</th><th>Value</th><th>Closed On</th><th>Rep</th></tr></thead>
                    <tbody>
                        @foreach($topDeals as $i => $deal)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><a href="{{ route('deals.show', $deal) }}" class="text-bold">{{ $deal->title }}</a></td>
                                <td>{{ $deal->company?->name ?? '—' }}</td>
                                <td>{{ $deal->contact?->full_name ?? '—' }}</td>
                                <td><strong class="text-success">{{ $deal->formatted_value }}</strong></td>
                                <td class="text-sm">{{ $deal->actual_close_date?->format('M d, Y') }}</td>
                                <td class="text-sm">{{ $deal->assignee?->name ?? '—' }}</td>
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
    const monthlyData = @json($monthlyRevenue);
    const labels = monthlyData.map(d=>d.month);
    const revenue = monthlyData.map(d=>parseFloat(d.total_revenue));
    const counts = monthlyData.map(d=>d.deals_count);

    new Chart(document.getElementById('monthlyRevenueChart').getContext('2d'),{
        type:'bar',
        data:{
            labels:labels.map(m=>{const months=['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];return months[m]||m}),
            datasets:[{
                label:'Revenue',data:revenue,
                backgroundColor:'rgba(16,185,129,0.2)',borderColor:'#10B981',borderWidth:2,borderRadius:6
            }]
        },
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'$'+(v/1000).toFixed(0)+'K'}},x:{grid:{display:false}}}}
    });

    new Chart(document.getElementById('dealsWonLostChart').getContext('2d'),{
        type:'doughnut',
        data:{
            labels:['Won','Lost'],
            datasets:[{data:[{{ $summary['total_deals_won'] }},{{ $summary['total_deals_lost'] }}],backgroundColor:['#10B981','#EF4444'],borderWidth:0,hoverOffset:6}]
        },
        options:{responsive:true,maintainAspectRatio:false,cutout:'65%',plugins:{legend:{position:'bottom'}}}
    });
});
</script>
@endpush