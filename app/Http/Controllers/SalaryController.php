<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;


class SalaryController extends Controller
{
    public function Salarypost()
    {
        $salaries = Salary::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('Salary.salary', compact('salaries'));
    }

    public function Salary(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        Salary::create([
            'amount' => $request->amount,
            'notes' => $request->notes,
            'date' => now(),
            'user_id' => auth()->id() // ✅ ضروري جداً
        ]);


        return redirect()->back()->with('success', 'Salary added successfully!');
    }
}
