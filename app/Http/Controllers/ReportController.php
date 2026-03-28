<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Task;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('reports.index');
    }

    /**
     * Sales Overview Report
     */
    public function salesOverview(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfYear()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // Revenue by month
        $monthlyRevenue = Deal::won()
            ->whereBetween('actual_close_date', [$startDate, $endDate])
            ->select(
                DB::raw('DATE_FORMAT(actual_close_date, "%Y-%m") as month'),
                DB::raw('COUNT(*) as deals_count'),
                DB::raw('SUM(value) as total_revenue'),
                DB::raw('AVG(value) as avg_deal_size')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top deals
        $topDeals = Deal::won()
            ->with(['contact', 'company', 'assignee'])
            ->whereBetween('actual_close_date', [$startDate, $endDate])
            ->orderByDesc('value')
            ->limit(10)
            ->get();

        // Sales by rep
        $salesByRep = Deal::won()
            ->whereBetween('actual_close_date', [$startDate, $endDate])
            ->select(
                'assigned_to',
                DB::raw('COUNT(*) as deals_count'),
                DB::raw('SUM(value) as total_value'),
                DB::raw('AVG(value) as avg_value')
            )
            ->groupBy('assigned_to')
            ->with('assignee')
            ->orderByDesc('total_value')
            ->get();

        // Summary
        $summary = [
            'total_revenue' => Deal::won()->whereBetween('actual_close_date', [$startDate, $endDate])->sum('value'),
            'total_deals_won' => Deal::won()->whereBetween('actual_close_date', [$startDate, $endDate])->count(),
            'total_deals_lost' => Deal::lost()->whereBetween('actual_close_date', [$startDate, $endDate])->count(),
            'avg_deal_size' => Deal::won()->whereBetween('actual_close_date', [$startDate, $endDate])->avg('value') ?: 0,
            'win_rate' => $this->calculateWinRate($startDate, $endDate),
            'avg_sales_cycle' => $this->calculateAvgSalesCycle($startDate, $endDate),
        ];

        return view('reports.sales-overview', compact(
            'monthlyRevenue', 'topDeals', 'salesByRep', 'summary',
            'startDate', 'endDate'
        ));
    }

    /**
     * Pipeline Report
     */
    public function pipeline(Request $request)
    {
        $pipelineByStage = Deal::open()
            ->select(
                'stage',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(value) as total_value'),
                DB::raw('AVG(value) as avg_value'),
                DB::raw('SUM(value * probability / 100) as weighted_value')
            )
            ->groupBy('stage')
            ->get();

        $pipelineByOwner = Deal::open()
            ->select(
                'assigned_to',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(value) as total_value')
            )
            ->groupBy('assigned_to')
            ->with('assignee')
            ->orderByDesc('total_value')
            ->get();

        $staleDeals = Deal::open()
            ->where('updated_at', '<', now()->subDays(30))
            ->with(['contact', 'company', 'assignee'])
            ->orderBy('updated_at')
            ->limit(20)
            ->get();

        $overdueDeals = Deal::overdue()
            ->with(['contact', 'company', 'assignee'])
            ->orderBy('expected_close_date')
            ->get();

        $summary = [
            'total_pipeline_value' => Deal::open()->sum('value'),
            'weighted_pipeline' => Deal::open()->get()->sum('weighted_value'),
            'total_open_deals' => Deal::open()->count(),
            'avg_probability' => round(Deal::open()->avg('probability'), 1),
            'deals_closing_this_month' => Deal::closingThisMonth()->count(),
            'closing_value_this_month' => Deal::closingThisMonth()->sum('value'),
        ];

        return view('reports.pipeline', compact(
            'pipelineByStage', 'pipelineByOwner', 'staleDeals',
            'overdueDeals', 'summary'
        ));
    }

    /**
     * Lead Report
     */
    public function leads(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfYear()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $leadsBySource = Lead::whereBetween('created_at', [$startDate, $endDate])
            ->select('source', DB::raw('COUNT(*) as count'))
            ->whereNotNull('source')
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        $leadsByStatus = Lead::whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        $leadsByMonth = Lead::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as converted'),
                DB::raw('SUM(CASE WHEN status = "lost" THEN 1 ELSE 0 END) as lost')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $conversionBySource = Lead::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('source')
            ->select(
                'source',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "converted" THEN 1 ELSE 0 END) as converted')
            )
            ->groupBy('source')
            ->get()
            ->map(function ($item) {
                $item->conversion_rate = $item->total > 0
                    ? round(($item->converted / $item->total) * 100, 1)
                    : 0;
                return $item;
            });

        $summary = [
            'total_leads' => Lead::whereBetween('created_at', [$startDate, $endDate])->count(),
            'converted' => Lead::converted()->whereBetween('created_at', [$startDate, $endDate])->count(),
            'conversion_rate' => $this->calculateLeadConversionRate($startDate, $endDate),
            'avg_score' => round(Lead::whereBetween('created_at', [$startDate, $endDate])->avg('score'), 1),
            'total_estimated_value' => Lead::open()->sum('estimated_value'),
        ];

        return view('reports.leads', compact(
            'leadsBySource', 'leadsByStatus', 'leadsByMonth',
            'conversionBySource', 'summary', 'startDate', 'endDate'
        ));
    }

    /**
     * Activity Report
     */
    public function activities(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $activityByType = Activity::whereBetween('created_at', [$startDate, $endDate])
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->orderByDesc('count')
            ->get();

        $activityByUser = Activity::whereBetween('created_at', [$startDate, $endDate])
            ->select('user_id', DB::raw('COUNT(*) as count'))
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $dailyActivity = Activity::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $taskCompletion = [
            'total' => Task::whereBetween('created_at', [$startDate, $endDate])->count(),
            'completed' => Task::completed()->whereBetween('completed_at', [$startDate, $endDate])->count(),
            'overdue' => Task::overdue()->count(),
        ];

        return view('reports.activities', compact(
            'activityByType', 'activityByUser', 'dailyActivity',
            'taskCompletion', 'startDate', 'endDate'
        ));
    }

    // ─── Helper methods ─────────────────────────────────────

    private function calculateWinRate($start, $end): float
    {
        $closed = Deal::closed()->whereBetween('actual_close_date', [$start, $end])->count();
        $won = Deal::won()->whereBetween('actual_close_date', [$start, $end])->count();

        return $closed > 0 ? round(($won / $closed) * 100, 1) : 0;
    }

    private function calculateAvgSalesCycle($start, $end): float
    {
        $deals = Deal::won()
            ->whereBetween('actual_close_date', [$start, $end])
            ->get();

        if ($deals->isEmpty()) return 0;

        $totalDays = $deals->sum(fn($d) => $d->created_at->diffInDays($d->actual_close_date));

        return round($totalDays / $deals->count(), 1);
    }

    private function calculateLeadConversionRate($start, $end): float
    {
        $total = Lead::whereBetween('created_at', [$start, $end])->count();
        $converted = Lead::converted()->whereBetween('created_at', [$start, $end])->count();

        return $total > 0 ? round(($converted / $total) * 100, 1) : 0;
    }
}