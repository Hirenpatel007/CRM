@extends('layouts.app')

@section('title', 'Activity Log')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Activity Log</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-history"></i> Activity Log</h1>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('activities.index') }}" class="filter-bar">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search activities..." value="{{ request('search') }}">
                </div>
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    @foreach($activityTypes as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
                <select name="user_id" class="form-control">
                    <option value="">All Users</option>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="From">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="To">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search','type','user_id','date_from','date_to']))
                    <a href="{{ route('activities.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Activity Timeline -->
    <div class="card">
        <div class="card-body p-0">
            @if($activities->count() > 0)
                <div class="activity-timeline">
                    @php $lastDate = null; @endphp
                    @foreach($activities as $activity)
                        @php $currentDate = $activity->created_at->format('Y-m-d'); @endphp
                        @if($currentDate !== $lastDate)
                            <div class="timeline-date-header">
                                <span>{{ $activity->created_at->format('l, F j, Y') }}</span>
                                @if($activity->created_at->isToday())
                                    <span class="badge badge-primary">Today</span>
                                @elseif($activity->created_at->isYesterday())
                                    <span class="badge badge-secondary">Yesterday</span>
                                @endif
                            </div>
                            @php $lastDate = $currentDate; @endphp
                        @endif

                        <div class="timeline-item">
                            <div class="timeline-line"></div>
                            <div class="timeline-dot" style="background: {{ $activity->type_color }};">
                                <i class="{{ $activity->type_icon }}" style="font-size:0.65rem;color:#fff;"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <span class="timeline-text">{{ $activity->description }}</span>
                                    <span class="timeline-time">{{ $activity->created_at->format('g:i A') }}</span>
                                </div>
                                <div class="timeline-meta">
                                    @if($activity->user)
                                        <span class="d-flex align-center gap-1">
                                            <img src="{{ $activity->user->avatar_url }}" style="width:18px;height:18px;border-radius:50%;">
                                            {{ $activity->user->name }}
                                        </span>
                                    @endif
                                    @if($activity->activitable)
                                        <span class="badge badge-secondary" style="font-size:0.6rem;">
                                            {{ class_basename($activity->activitable_type) }}
                                        </span>
                                    @endif
                                    @if($activity->ip_address)
                                        <span class="text-muted" style="font-size:0.7rem;">IP: {{ $activity->ip_address }}</span>
                                    @endif
                                </div>
                                @if($activity->details)
                                    <p class="timeline-details">{{ $activity->details }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card-footer">
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $activities->firstItem() ?? 0 }} to {{ $activities->lastItem() ?? 0 }} of {{ $activities->total() }}
                        </div>
                        {{ $activities->links() }}
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-history"></i>
                    <h3>No activities found</h3>
                    <p>Activities will be logged automatically as you use the CRM.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .activity-timeline{padding:20px 0}
    .timeline-date-header{display:flex;align-items:center;gap:10px;padding:14px 30px;background:var(--gray-50);font-weight:600;font-size:.88rem;color:var(--text-primary);border-bottom:1px solid var(--border-color);border-top:1px solid var(--border-color)}
    .timeline-item{display:flex;align-items:flex-start;gap:16px;padding:14px 30px;position:relative;transition:var(--transition)}
    .timeline-item:hover{background:var(--gray-50)}
    .timeline-line{position:absolute;left:43px;top:0;bottom:0;width:2px;background:var(--border-color)}
    .timeline-dot{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;position:relative;z-index:1}
    .timeline-content{flex:1;min-width:0}
    .timeline-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:4px}
    .timeline-text{font-size:.88rem;font-weight:450;color:var(--text-primary);line-height:1.4}
    .timeline-time{font-size:.75rem;color:var(--text-secondary);white-space:nowrap;flex-shrink:0}
    .timeline-meta{display:flex;align-items:center;gap:10px;font-size:.78rem;color:var(--text-secondary);flex-wrap:wrap}
    .timeline-details{font-size:.82rem;color:var(--text-secondary);margin-top:6px;padding:8px 12px;background:var(--gray-50);border-radius:var(--radius);border-left:3px solid var(--primary)}
</style>
@endpush