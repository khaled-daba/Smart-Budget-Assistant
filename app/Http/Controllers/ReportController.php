<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function show()
    {
        return view('Reports.report');
    }

    public function generate(Request $request)
    {
        $type = $request->input('type');
        $items = collect(); // default empty

        switch ($type) {
            case 'daily':
                $date = Carbon::parse($request->input('date'));
                $items = Expense::where('user_id', auth()->id())
                    ->whereDate('date', $date)
                    ->get();
                break;

            case 'weekly':
                $start = Carbon::parse($request->input('week_start'));
                $end = $start->copy()->endOfWeek(6);
                $items = Expense::with('category')
                    ->where('user_id', auth()->id())
                    ->whereBetween('date', [$start, $end])
                    ->get();
                break;

            case 'monthly':
                $month = $request->input('month') ?? now()->month;
                $year = now()->year;
                $items = Expense::with('category')
                    ->where('user_id', auth()->id())
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->get();
                break;
        }

        return view('reports.report', compact('items', 'type'));
    }
}
