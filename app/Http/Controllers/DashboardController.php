<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Task;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        // ─── Summary Cards ──────────────────────────────────
        $totalContacts = Contact::count();
        $totalCompanies = Company::count();
        $totalLeads = Lead::open()->count();
        $totalDeals = Deal::open()->count();

        $totalDealValue = Deal::open()->sum('value');
        $wonDealValue = Deal::won()
            ->whereMonth('actual_close_date', now()->month)
            ->whereYear('actual_close_date', now()->year)
            ->sum('value');

        $newLeadsThisMonth = Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $conversionRate = Lead::count() > 0
            ? round((Lead::converted()->count() / Lead::count()) * 100, 1)
            : 0;

        // ─── Tasks Summary ──────────────────────────────────
        $overdueTasks = Task::overdue()->count();
        $todayTasks = Task::dueToday()->count();
        $upcomingTasks = Task::upcoming(7)->count();
        $completedTasksThisWeek = Task::completed()
            ->whereBetween('completed_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // ─── Deal Pipeline Summary ──────────────────────────
        $dealsByStage = Deal::open()
            ->select('stage', DB::raw('COUNT(*) as count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('stage')
            ->get()
            ->keyBy('stage');

        // ─── Recent Activities ──────────────────────────────
        $recentActivities = Activity::with('user')
            ->latest()
            ->limit(15)
            ->get();

        // ─── Monthly Revenue Chart Data ─────────────────────
        $monthlyRevenue = Deal::won()
            ->whereYear('actual_close_date', now()->year)
            ->select(
                DB::raw('MONTH(actual_close_date) as month'),
                DB::raw('SUM(value) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $revenueChartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $revenueChartData[] = $monthlyRevenue[$i] ?? 0;
        }

        // ─── Leads by Source Chart ──────────────────────────
        $leadsBySource = Lead::select('source', DB::raw('COUNT(*) as count'))
            ->whereNotNull('source')
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        // ─── Leads by Status Chart ──────────────────────────
        $leadsByStatus = Lead::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->orderByDesc('count')
            ->get();

        // ─── Top Sales Reps ─────────────────────────────────
        $topSalesReps = Deal::won()
            ->whereYear('actual_close_date', now()->year)
            ->select('assigned_to', DB::raw('COUNT(*) as deals_count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('assigned_to')
            ->with('assignee')
            ->orderByDesc('total_value')
            ->limit(5)
            ->get();

        // ─── Upcoming Tasks ─────────────────────────────────
        $upcomingTasksList = Task::open()
            ->with(['assignee', 'taskable'])
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        // ─── Recent Deals ───────────────────────────────────
        $recentDeals = Deal::with(['contact', 'company', 'assignee'])
            ->latest()
            ->limit(5)
            ->get();

        // ─── Recent Contacts ────────────────────────────────
        $recentContacts = Contact::with(['company', 'owner'])
            ->latest()
            ->limit(5)
            ->get();

        // ─── Deals Closing This Month ───────────────────────
        $dealsClosingThisMonth = Deal::closingThisMonth()
            ->with(['contact', 'company', 'assignee'])
            ->orderBy('expected_close_date')
            ->get();

        // ─── Monthly Stats Comparison ───────────────────────
        $thisMonthDeals = Deal::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->count();
        $lastMonthDeals = Deal::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)->count();
        $dealsGrowth = $lastMonthDeals > 0
            ? round((($thisMonthDeals - $lastMonthDeals) / $lastMonthDeals) * 100, 1)
            : ($thisMonthDeals > 0 ? 100 : 0);

        $thisMonthLeads = Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->count();
        $lastMonthLeads = Lead::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)->count();
        $leadsGrowth = $lastMonthLeads > 0
            ? round((($thisMonthLeads - $lastMonthLeads) / $lastMonthLeads) * 100, 1)
            : ($thisMonthLeads > 0 ? 100 : 0);

        return view('dashboard.index', compact(
            'totalContacts',
            'totalCompanies',
            'totalLeads',
            'totalDeals',
            'totalDealValue',
            'wonDealValue',
            'newLeadsThisMonth',
            'conversionRate',
            'overdueTasks',
            'todayTasks',
            'upcomingTasks',
            'completedTasksThisWeek',
            'dealsByStage',
            'recentActivities',
            'revenueChartData',
            'leadsBySource',
            'leadsByStatus',
            'topSalesReps',
            'upcomingTasksList',
            'recentDeals',
            'recentContacts',
            'dealsClosingThisMonth',
            'dealsGrowth',
            'leadsGrowth',
            'thisMonthDeals',
            'thisMonthLeads'
        ));
    }

    public function getChartData(Request $request)
    {
        $type = $request->get('type', 'revenue');
        $period = $request->get('period', 'monthly');

        switch ($type) {
            case 'revenue':
                return $this->getRevenueChartData($period);
            case 'leads':
                return $this->getLeadsChartData($period);
            case 'deals':
                return $this->getDealsChartData($period);
            case 'pipeline':
                return $this->getPipelineChartData();
            default:
                return response()->json(['error' => 'Invalid chart type'], 400);
        }
    }

    private function getRevenueChartData($period)
    {
        if ($period === 'monthly') {
            $data = Deal::won()
                ->whereYear('actual_close_date', now()->year)
                ->select(
                    DB::raw('MONTH(actual_close_date) as period'),
                    DB::raw('SUM(value) as total')
                )
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            $values = array_fill(0, 12, 0);

            foreach ($data as $item) {
                $values[$item->period - 1] = (float) $item->total;
            }
        } else {
            $data = Deal::won()
                ->where('actual_close_date', '>=', now()->subWeeks(12))
                ->select(
                    DB::raw('YEARWEEK(actual_close_date) as period'),
                    DB::raw('SUM(value) as total')
                )
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $labels = [];
            $values = [];
            for ($i = 11; $i >= 0; $i--) {
                $week = now()->subWeeks($i);
                $labels[] = 'W' . $week->weekOfYear;
                $yearweek = $week->format('oW');
                $found = $data->firstWhere('period', $yearweek);
                $values[] = $found ? (float) $found->total : 0;
            }
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    private function getLeadsChartData($period)
    {
        $data = Lead::whereYear('created_at', now()->year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total'),
                'status'
            )
            ->groupBy('month', 'status')
            ->orderBy('month')
            ->get();

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $statuses = ['new', 'contacted', 'qualified', 'converted', 'lost'];
        $datasets = [];

        foreach ($statuses as $status) {
            $values = array_fill(0, 12, 0);
            foreach ($data->where('status', $status) as $item) {
                $values[$item->month - 1] = $item->total;
            }
            $datasets[$status] = $values;
        }

        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets,
        ]);
    }

    private function getDealsChartData($period)
    {
        $data = Deal::whereYear('created_at', now()->year)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(value) as total_value')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $counts = array_fill(0, 12, 0);
        $values = array_fill(0, 12, 0);

        foreach ($data as $item) {
            $counts[$item->month - 1] = $item->count;
            $values[$item->month - 1] = (float) $item->total_value;
        }

        return response()->json([
            'labels' => $labels,
            'counts' => $counts,
            'values' => $values,
        ]);
    }

    private function getPipelineChartData()
    {
        $stages = Deal::open()
            ->select('stage', DB::raw('COUNT(*) as count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('stage')
            ->get();

        return response()->json([
            'labels' => $stages->pluck('stage')->map(fn($s) => ucwords(str_replace('_', ' ', $s)))->toArray(),
            'counts' => $stages->pluck('count')->toArray(),
            'values' => $stages->pluck('total_value')->toArray(),
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $contacts = Contact::search($query)->limit(5)->get()->map(fn($c) => [
            'id' => $c->id,
            'text' => $c->full_name,
            'type' => 'contact',
            'sub' => $c->email ?? $c->phone ?? '',
            'url' => route('contacts.show', $c->id),
        ]);

        $companies = Company::search($query)->limit(5)->get()->map(fn($c) => [
            'id' => $c->id,
            'text' => $c->name,
            'type' => 'company',
            'sub' => $c->industry ?? '',
            'url' => route('companies.show', $c->id),
        ]);

        $leads = Lead::search($query)->limit(5)->get()->map(fn($l) => [
            'id' => $l->id,
            'text' => $l->title,
            'type' => 'lead',
            'sub' => $l->full_name,
            'url' => route('leads.show', $l->id),
        ]);

        $deals = Deal::search($query)->limit(5)->get()->map(fn($d) => [
            'id' => $d->id,
            'text' => $d->title,
            'type' => 'deal',
            'sub' => $d->formatted_value,
            'url' => route('deals.show', $d->id),
        ]);

        $results = collect()
            ->merge($contacts)
            ->merge($companies)
            ->merge($leads)
            ->merge($deals);

        return response()->json(['results' => $results]);
    }
}