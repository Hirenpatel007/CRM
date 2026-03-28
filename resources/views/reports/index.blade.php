@extends('layouts.app')

@section('title', 'Reports')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Reports</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
    </div>

    <div class="reports-grid">
        <a href="{{ route('reports.sales-overview') }}" class="report-card">
            <div class="report-card-icon" style="background: var(--success-light); color: var(--success);">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="report-card-info">
                <h3>Sales Overview</h3>
                <p>Revenue trends, top deals, sales by rep</p>
            </div>
            <i class="fas fa-chevron-right report-card-arrow"></i>
        </a>

        <a href="{{ route('reports.pipeline') }}" class="report-card">
            <div class="report-card-icon" style="background: var(--info-light); color: var(--info);">
                <i class="fas fa-funnel-dollar"></i>
            </div>
            <div class="report-card-info">
                <h3>Pipeline Report</h3>
                <p>Pipeline analysis, stale deals, forecasting</p>
            </div>
            <i class="fas fa-chevron-right report-card-arrow"></i>
        </a>

        <a href="{{ route('reports.leads') }}" class="report-card">
            <div class="report-card-icon" style="background: var(--warning-light); color: var(--warning);">
                <i class="fas fa-fire"></i>
            </div>
            <div class="report-card-info">
                <h3>Lead Report</h3>
                <p>Lead sources, conversion rates, trends</p>
            </div>
            <i class="fas fa-chevron-right report-card-arrow"></i>
        </a>

        <a href="{{ route('reports.activities') }}" class="report-card">
            <div class="report-card-icon" style="background: #F3E8FF; color: var(--purple);">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="report-card-info">
                <h3>Activity Report</h3>
                <p>Team activity, task completion, daily metrics</p>
            </div>
            <i class="fas fa-chevron-right report-card-arrow"></i>
        </a>
    </div>
@endsection

@push('styles')
<style>
    .reports-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px}
    .report-card{display:flex;align-items:center;gap:18px;padding:24px;background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:var(--shadow-sm);transition:var(--transition);color:var(--text-primary)}
    .report-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);border-color:var(--primary);color:var(--text-primary)}
    .report-card-icon{width:56px;height:56px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0}
    .report-card-info{flex:1}
    .report-card-info h3{font-size:1.05rem;font-weight:600;margin-bottom:4px}
    .report-card-info p{font-size:.82rem;color:var(--text-secondary);margin:0}
    .report-card-arrow{color:var(--gray-400);font-size:.9rem}
</style>
@endpush