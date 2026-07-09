<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerChild;
use App\Models\Invoice;
use App\Models\PlayBill;
use App\Models\Session;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return $this->customerReports($request);
    }

    public function customerReports(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());

        $fromDate = Carbon::parse($from)->startOfDay();
        $toDate = Carbon::parse($to)->endOfDay();

        $customers = Customer::withCount([
            'visits as period_visits' => fn($query) => $query->whereBetween('visited_at', [$fromDate, $toDate]),
        ])
            ->with(['visits' => fn($query) => $query->whereBetween('visited_at', [$fromDate, $toDate])->latest('visited_at')])
            ->latest()
            ->get();

        $sessions = Session::with(['customer', 'package'])
            ->whereBetween('start_time', [$fromDate, $toDate])
            ->latest('start_time')
            ->get();

        $stats = [
            'visits' => Visit::whereBetween('visited_at', [$fromDate, $toDate])->count(),
            'credits_minutes' => floor($customers->sum('credit_seconds') / 60),
            'loyalty_points' => $customers->sum('loyalty_points'),
            'customers' => $customers->count(),
        ];

        $usagePatterns = [
            'total_sessions' => $sessions->count(),
            'avg_minutes' => $sessions->count()
                ? round($sessions->avg(fn($session) => Carbon::parse($session->start_time)->diffInMinutes($session->actual_end_time ?? $session->end_time)), 1)
                : 0,
            'extra_sessions' => $sessions->filter(fn($session) => ($session->extra_seconds ?? 0) > 0)->count(),
            'top_customer' => optional($customers->sortByDesc('period_visits')->first())->name ?? '-',
        ];

        return view('reports.customers', compact(
            'from',
            'to',
            'customers',
            'stats',
            'usagePatterns'
        ));
    }

    public function salesReports(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());
        $fromDate = Carbon::parse($from)->startOfDay();
        $toDate = Carbon::parse($to)->endOfDay();

        $bills = PlayBill::with(['customer', 'session.package'])
            ->whereBetween('paid_at', [$fromDate, $toDate])
            ->latest('paid_at')
            ->get();

        $dailySales = PlayBill::select(
            DB::raw('DATE(paid_at) as report_date'),
            DB::raw('COUNT(*) as bills_count'),
            DB::raw('SUM(total_amount) as total')
        )
            ->whereBetween('paid_at', [$fromDate, $toDate])
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->orderBy('report_date')
            ->get();

        $packageRevenue = PlayBill::query()
            ->join('sessions_manage', 'play_bills.session_id', '=', 'sessions_manage.id')
            ->join('packages', 'sessions_manage.package_id', '=', 'packages.id')
            ->select(
                'packages.name',
                DB::raw('COUNT(play_bills.id) as bills_count'),
                DB::raw('SUM(play_bills.package_cost) as package_revenue'),
                DB::raw('SUM(play_bills.extra_amount) as extra_revenue'),
                DB::raw('SUM(play_bills.total_amount) as total_revenue')
            )
            ->whereBetween('play_bills.paid_at', [$fromDate, $toDate])
            ->groupBy('packages.id', 'packages.name')
            ->orderByDesc('total_revenue')
            ->get();

        $stats = [
            'sales' => $bills->sum('total_amount'),
            'bills' => $bills->count(),
            'extra_revenue' => $bills->sum('extra_amount'),
            'discounts' => $bills->sum('discount_amount'),
        ];

        return view('reports.sales', compact('from', 'to', 'bills', 'dailySales', 'packageRevenue', 'stats'));
    }

    public function ageReport(Request $request): View
    {
        $selectedCategory = $request->input('category', 'all');

        $childrenQuery = CustomerChild::with('customer')
            ->orderBy('type')
            ->orderBy('name');

        if (in_array($selectedCategory, ['below_2', 'above_2', 'adult', 'adults'], true)) {
            $childrenQuery->where('type', $selectedCategory);
        }

        $childrenByType = $childrenQuery->get()
            ->groupBy(fn ($child) => $child->type ?? 'unknown');

        $typeLabels = [
            'below_2' => 'Below 2 year',
            'above_2' => 'Above 2 year',
            'adult' => 'Adult',
            'adults' => 'Adult',
            'unknown' => 'Unassigned',
        ];

        return view('reports.agereport', compact('childrenByType', 'typeLabels', 'selectedCategory'));
    }

    public function accountsReports(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->endOfMonth()->toDateString());
        $fromDate = Carbon::parse($from)->startOfDay();
        $toDate = Carbon::parse($to)->endOfDay();

        $paymentSummary = PlayBill::select(
            'payment_mode',
            DB::raw('COUNT(*) as bills_count'),
            DB::raw('SUM(total_amount) as total')
        )
            ->whereBetween('paid_at', [$fromDate, $toDate])
            ->groupBy('payment_mode')
            ->orderByDesc('total')
            ->get();

        $bills = PlayBill::with(['customer'])
            ->whereBetween('paid_at', [$fromDate, $toDate])
            ->latest('paid_at')
            ->get();

        $outstandingInvoices = Invoice::with('customer')
            ->whereIn('status', ['pending', 'partial'])
            ->latest()
            ->get()
            ->filter(fn($invoice) => $invoice->balance > 0)
            ->values();

        $stats = [
            'cash_flow' => $bills->sum('total_amount'),
            'cash' => $bills->where('payment_mode', 'cash')->sum('total_amount'),
            'digital' => $bills->whereIn('payment_mode', ['upi', 'card'])->sum('total_amount'),
            'outstanding' => $outstandingInvoices->sum(fn($invoice) => $invoice->balance),
        ];

        return view('reports.accounts', compact('from', 'to', 'paymentSummary', 'bills', 'outstandingInvoices', 'stats'));
    }
}
