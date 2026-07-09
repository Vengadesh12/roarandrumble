<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Ledger;
use App\Models\Package;
use App\Models\PlayBill;
use App\Models\Session as PlaySession;
use App\Models\Transaction;
use App\Models\Visit;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     $invoices      = Invoice::with(['customer', 'payments'])->latest()->get();
    //     $totalInvoices = $invoices->count();
    //     $totalRevenue  = $invoices->sum('grand_total');
    //     $pending       = $invoices
    //         ->where('status', '!=', 'paid')
    //         ->sum(fn (Invoice $invoice) => max((float) $invoice->balance, 0));
    //     $dropped       = Invoice::where('status', 'dropped')->count();
    //     $recentInvoices = $invoices->take(5);

    //     return view('dashboard', compact(
    //         'totalInvoices',
    //         'totalRevenue',
    //         'pending',
    //         'dropped',
    //         'recentInvoices'
    //     ));
    // }

    public function index()
    {
        $cash             = Ledger::whereIn('name', ['Cash', 'Bank'])->get()->sum->balance;
        $totalOutstanding = Ledger::where('type', 'asset')->get()->sum->balance;
        $totalIncome      = Ledger::where('type', 'income')->get()->sum->balance;
        $totalExpense     = Ledger::where('type', 'expense')->get()->sum->balance;
        $recentInvoices   = Invoice::with('customer')->latest()->take(5)->get();

        $customers      = Customer::withCount('visits')->latest()->get();
        $sessions       = PlaySession::with(['customer', 'package'])->latest()->get();
        $activeSessions = $sessions->where('is_active', true);
        $packages       = Package::latest()->get();
        $todayVisits    = Visit::whereDate('visited_at', today())->count();
        $topCustomers   = $customers->sortByDesc('visits_count')->take(5)->values();

        $playStats = [
            'customers'      => $customers->count(),
            'today_visits'   => $todayVisits,
            'active_sessions' => $activeSessions->count(),
            'overtime'       => $activeSessions->filter(fn($session) => now()->gt($session->end_time))->count(),
            'active_packages' => $packages->where('is_active', true)->count(),
            'credit_minutes' => floor($customers->sum('credit_seconds') / 60),
            'loyalty_points' => $customers->sum('loyalty_points'),
        ];

        $monthlyIncome = Transaction::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(credit) as total')
        )->whereHas('ledger', function ($q) {
            $q->where('type', 'income'); // Sales ledger
        })
            ->groupBy(DB::raw('MONTH(date)'))
            ->orderBy('month')
            ->get();

        $monthlyExpense = Transaction::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(debit) as total')
        )
            ->whereHas('ledger', fn($q) => $q->where('type', 'expense'))
            ->groupBy(DB::raw('MONTH(date)'))
            ->orderBy('month')
            ->get();

        $months      = [];
        $incomeData  = [];
        $expenseData = [];
        $profitData  = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));

            $income  = $monthlyIncome->firstWhere('month', $i)?->total ?? 0;
            $expense = $monthlyExpense->firstWhere('month', $i)?->total ?? 0;

            $incomeData[]  = (float) $income;
            $expenseData[] = (float) $expense;
            $profitData[]  = (float) $income - (float) $expense;
        }

        $customerRevenue = $customers
            ->map(fn($c) => [
                'name'  => $c->name,
                'total' => $c->visits_count,
            ])
            ->sortByDesc('total')
            ->take(5)
            ->values();

        // 🔹 Daily cash flow (last 7 days)
        $dailyCash = Transaction::select(
            DB::raw('DATE(date) as day'),
            DB::raw('SUM(debit - credit) as total')
        )
            ->where('date', '>=', now()->subDays(7))
            ->groupBy(DB::raw('DATE(date)'))
            ->orderBy('day')
            ->get();

        $days     = [];
        $cashFlow = [];

        foreach ($dailyCash as $d) {
            $days[]     = $d['day'];
            $cashFlow[] = (float) $d['total'];
        }

        $cashAmount = PlayBill::where('payment_mode', 'cash')
            ->sum('total_amount');

        $upiAmount = PlayBill::where('payment_mode', 'upi')
            ->sum('total_amount');

        $cardAmount = PlayBill::where('payment_mode', 'card')
            ->sum('total_amount');

        return view('dashboard', compact(
            'cash',
            'totalOutstanding',
            'totalIncome',
            'totalExpense',
            'playStats',
            'topCustomers',
            'activeSessions',
            'recentInvoices',
            'months',
            'incomeData',
            'expenseData',
            'profitData',
            'customerRevenue',
            'days',
            'cashFlow',
            'cashAmount',
            'upiAmount',
            'cardAmount'
        ));
    }
}
