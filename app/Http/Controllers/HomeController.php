<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Expense;
use App\Models\ScheduledPayment;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $salaries = Salary::where('user_id', auth()->id())->get();
        $expenses = Expense::where('user_id', auth()->id())->get();

        $totalSalary = $salaries->sum('amount');
        $totalExpenses = $expenses->sum('amount');
        $balance = $totalSalary - $totalExpenses;

        session([
            'totalSalary' => $totalSalary,
            'totalExpenses' => $totalExpenses,
            'balance' => $balance
        ]);

        $today = Carbon::today();
        $todayExpenses = Expense::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->orderBy('date', 'desc')
            ->get();

        // ✅ جلب الدفعات المجدولة
        $scheduledPayments = ScheduledPayment::where('user_id', auth()->id())
            ->orderBy('payment_date', 'asc')
            ->get();

        // ✅ حساب عدد الدفعات القريبة (خلال 24 ساعة)
        $upcomingCount = ScheduledPayment::where('user_id', auth()->id())
            ->whereBetween('payment_date', [Carbon::now(), Carbon::now()->addDay()])
            ->count();

        return view('Home.home', compact('todayExpenses', 'scheduledPayments', 'upcomingCount'));
    }
}
