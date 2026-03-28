@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <span class="current"><i class="fas fa-th-large"></i> Dashboard</span>
@endsection

@section('content')
    <!-- Welcome Header -->
    <div class="page-header">
        <div>
            <h1>Welcome back, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-secondary">Here's what's happening with your CRM today.</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Contact
            </a>
            <a href="{{ route('deals.create') }}" class="btn btn-outline-primary">
                <i class="fas fa-handshake"></i> New Deal
            </a>
        </div>
    </div>

    <!-- Stats Cards Row 1 -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total Contacts</h3>
                <div class="stat-card-value">{{ number_format($totalContacts) }}</div>
                <div class="stat-card-change positive">
                    <i class="fas fa-arrow-up"></i> Active accounts
                </div>
            </div>
            <div class="stat-card-icon icon-primary">
                <i class="fas fa-address-book"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Open Leads</h3>
                <div class="stat-card-value">{{ number_format($totalLeads) }}</div>
                <div class="stat-card-change {{ $leadsGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $leadsGrowth >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($leadsGrowth) }}% vs last month
                </div>
            </div>
            <div class="stat-card-icon icon-warning">
                <i class="fas fa-fire"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Open Deals</h3>
                <div class="stat-card-value">{{ number_format($totalDeals) }}</div>
                <div class="stat-card-change {{ $dealsGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $dealsGrowth >= 0 ? 'up' : 'down' }}"></i>
                    {{ abs($dealsGrowth) }}% vs last month
                </div>
            </div>
            <div class="stat-card-icon icon-info">
                <i class="fas fa-handshake"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Pipeline Value</h3>
                <div class="stat-card-value">{{ format_currency($totalDealValue) }}</div>
                <div class="stat-card-change positive">
                    <i class="fas fa-chart-line"></i> Total open
                </div>
            </div>
            <div class="stat-card-icon icon-success">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards Row 2 -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Revenue This Month</h3>
                <div class="stat-card-value">{{ format_currency($wonDealValue) }}</div>
            </div>
            <div class="stat-card-icon icon-success">
                <i class="fas fa-trophy"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Conversion Rate</h3>
                <div class="stat-card-value">{{ $conversionRate }}%</div>
            </div>
            <div class="stat-card-icon icon-purple">
                <i class="fas fa-percentage"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Overdue Tasks</h3>
                <div class="stat-card-value">{{ $overdueTasks }}</div>
            </div>
            <div class="stat-card-icon icon-danger">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Companies</h3>
                <div class="stat-card-value">{{ number_format($totalCompanies) }}</div>
            </div>
            <div class="stat-card-icon icon-info">
                <i class="fas fa-building"></i>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="dashboard-grid">
        <!-- Revenue Chart -->
        <div class="card dashboard-chart-card">
            <div class="card-header">
                <h3><i class="fas fa-chart-line text-primary"></i> Monthly Revenue</h3>
                <div class="card-header-actions">
                    <select class="form-control" id="revenueChartPeriod" style="width:auto;min-width:120px;">
                        <option value="monthly">Monthly</option>
                        <option value="weekly">Weekly</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>

        <!-- Pipeline Chart -->
        <div class="card dashboard-chart-card">
            <div class="card-header">
                <h3><i class="fas fa-funnel-dollar text-info"></i> Deal Pipeline</h3>
            </div>
            <div class="card-body">
                <canvas id="pipelineChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Second Row: Leads by Source + Recent Activities -->
    <div class="dashboard-grid">
        <!-- Leads by Source -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-bullseye text-warning"></i> Leads by Source</h3>
            </div>
            <div class="card-body">
                <canvas id="leadSourceChart" height="280"></canvas>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-history text-secondary"></i> Recent Activities</h3>
                <a href="{{ route('activities.index') }}" class="btn btn-sm btn-ghost">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="activity-feed">
                    @forelse($recentActivities->take(8) as $activity)
                        <div class="activity-item">
                            <div class="activity-icon" style="color: {{ $activity->type_color }}">
                                <i class="{{ $activity->type_icon }}"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">{{ Str::limit($activity->description, 60) }}</p>
                                <span class="activity-time">
                                    {{ $activity->time_ago }}
                                    @if($activity->user)
                                        · {{ $activity->user->name }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="padding:30px;">
                            <i class="fas fa-history"></i>
                            <p>No recent activities</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Third Row: Upcoming Tasks + Recent Deals -->
    <div class="dashboard-grid">
        <!-- Upcoming Tasks -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-tasks text-primary"></i> Upcoming Tasks</h3>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-ghost">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($upcomingTasksList as $task)
                    <div class="task-item">
                        <div class="task-check">
                            <button class="task-check-btn {{ $task->status === 'completed' ? 'completed' : '' }}"
                                    onclick="toggleTask({{ $task->id }})" title="Toggle Complete">
                                <i class="fas {{ $task->status === 'completed' ? 'fa-check-circle' : 'fa-circle' }}"></i>
                            </button>
                        </div>
                        <div class="task-info">
                            <a href="{{ route('tasks.show', $task) }}" class="task-title">
                                {{ Str::limit($task->title, 45) }}
                            </a>
                            <div class="task-meta">
                                <span class="badge badge-{{ $task->priority === 'high' || $task->priority === 'urgent' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
                                @if($task->due_date)
                                    <span class="{{ $task->is_overdue ? 'text-danger' : 'text-secondary' }}">
                                        <i class="fas fa-clock"></i>
                                        {{ $task->due_date->format('M d') }}
                                        @if($task->is_overdue) (Overdue) @endif
                                    </span>
                                @endif
                                @if($task->assignee)
                                    <span class="text-secondary">
                                        <i class="fas fa-user"></i> {{ $task->assignee->name }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="padding:30px;">
                        <i class="fas fa-check-circle"></i>
                        <p>No upcoming tasks</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Deals -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-handshake text-success"></i> Recent Deals</h3>
                <a href="{{ route('deals.index') }}" class="btn btn-sm btn-ghost">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentDeals as $deal)
                    <div class="deal-item">
                        <div class="deal-info">
                            <a href="{{ route('deals.show', $deal) }}" class="deal-title">
                                {{ Str::limit($deal->title, 40) }}
                            </a>
                            <div class="deal-meta">
                                @if($deal->company)
                                    <span><i class="fas fa-building"></i> {{ $deal->company->name }}</span>
                                @endif
                                @if($deal->contact)
                                    <span><i class="fas fa-user"></i> {{ $deal->contact->full_name }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="deal-right">
                            <span class="deal-value">{{ $deal->formatted_value }}</span>
                            <span class="badge" style="background: {{ get_stage_color($deal->stage) }}20; color: {{ get_stage_color($deal->stage) }};">
                                {{ $deal->stage_label }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="padding:30px;">
                        <i class="fas fa-handshake"></i>
                        <p>No recent deals</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Top Sales Reps -->
    @if($topSalesReps->count() > 0)
    <div class="card mt-3">
        <div class="card-header">
            <h3><i class="fas fa-trophy text-warning"></i> Top Sales Representatives (This Year)</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Sales Rep</th>
                            <th>Deals Won</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topSalesReps as $index => $rep)
                            <tr>
                                <td>
                                    @if($index === 0)
                                        <span style="font-size:1.2rem;">🥇</span>
                                    @elseif($index === 1)
                                        <span style="font-size:1.2rem;">🥈</span>
                                    @elseif($index === 2)
                                        <span style="font-size:1.2rem;">🥉</span>
                                    @else
                                        #{{ $index + 1 }}
                                    @endif
                                </td>
                                <td>
                                    <div class="table-avatar">
                                        <img src="{{ $rep->assignee?->avatar_url }}" alt="">
                                        <span class="table-avatar-name">{{ $rep->assignee?->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td><strong>{{ $rep->deals_count }}</strong></td>
                                <td><strong class="text-success">{{ format_currency($rep->total_value) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .dashboard-chart-card .card-body {
        padding: 16px;
    }

    .activity-feed {
        max-height: 400px;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 22px;
        border-bottom: 1px solid var(--border-light);
        transition: var(--transition);
    }

    .activity-item:hover {
        background: var(--gray-50);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--gray-100);
        border-radius: var(--radius-full);
        flex-shrink: 0;
        font-size: 0.85rem;
    }

    .activity-text {
        font-size: 0.85rem;
        font-weight: 450;
        margin-bottom: 2px;
    }

    .activity-time {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .task-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 22px;
        border-bottom: 1px solid var(--border-light);
    }

    .task-item:last-child {
        border-bottom: none;
    }

    .task-check-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.2rem;
        color: var(--gray-400);
        transition: var(--transition);
        padding: 0;
    }

    .task-check-btn:hover {
        color: var(--success);
    }

    .task-check-btn.completed {
        color: var(--success);
    }

    .task-title {
        font-weight: 500;
        font-size: 0.9rem;
        color: var(--text-primary);
        display: block;
        margin-bottom: 4px;
    }

    .task-title:hover {
        color: var(--primary);
    }

    .task-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.78rem;
    }

    .deal-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 22px;
        border-bottom: 1px solid var(--border-light);
    }

    .deal-item:last-child {
        border-bottom: none;
    }

    .deal-title {
        font-weight: 500;
        font-size: 0.9rem;
        color: var(--text-primary);
        display: block;
        margin-bottom: 4px;
    }

    .deal-title:hover {
        color: var(--primary);
    }

    .deal-meta {
        display: flex;
        gap: 12px;
        font-size: 0.78rem;
        color: var(--text-secondary);
    }

    .deal-right {
        text-align: right;
    }

    .deal-value {
        display: block;
        font-weight: 700;
        font-size: 1rem;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    @media (max-width: 1024px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue',
                data: @json($revenueChartData),
                borderColor: '#4F46E5',
                backgroundColor: 'rgba(79, 70, 229, 0.08)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4F46E5',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return '$' + ctx.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(val) {
                            return '$' + (val / 1000).toFixed(0) + 'K';
                        }
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Pipeline Chart
    const pipeCtx = document.getElementById('pipelineChart').getContext('2d');
    const stages = @json($dealsByStage);
    const stageNames = ['prospecting', 'qualification', 'proposal', 'negotiation'];
    const stageLabels = ['Prospecting', 'Qualification', 'Proposal', 'Negotiation'];
    const stageColors = ['#6366F1', '#F59E0B', '#3B82F6', '#8B5CF6'];
    const stageCounts = stageNames.map(s => stages[s] ? stages[s].count : 0);
    const stageValues = stageNames.map(s => stages[s] ? parseFloat(stages[s].total_value) : 0);

    new Chart(pipeCtx, {
        type: 'bar',
        data: {
            labels: stageLabels,
            datasets: [{
                label: 'Deals',
                data: stageCounts,
                backgroundColor: stageColors.map(c => c + '30'),
                borderColor: stageColors,
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Lead Source Chart
    const leadCtx = document.getElementById('leadSourceChart').getContext('2d');
    const leadSources = @json($leadsBySource);
    const sourceColors = ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#3B82F6', '#8B5CF6', '#EC4899', '#06B6D4', '#F97316'];

    new Chart(leadCtx, {
        type: 'doughnut',
        data: {
            labels: leadSources.map(s => s.source ? s.source.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'Unknown'),
            datasets: [{
                data: leadSources.map(s => s.count),
                backgroundColor: sourceColors,
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 12, usePointStyle: true, pointStyle: 'circle' }
                }
            },
            cutout: '65%',
        }
    });
});

function toggleTask(taskId) {
    fetch(`/tasks/${taskId}/toggle-complete`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
    });
}
</script>
@endpush