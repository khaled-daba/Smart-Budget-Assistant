<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\Expense;
use App\Models\Category;

class ExpenseController extends Controller
{
    public function showAddExpenseForm()
    {
        $expenses = Expense::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        $categories = Category::where('user_id', auth()->id())->get();

        return view('Expense.expense', compact('expenses', 'categories'));
    }

    public function submitAddExpense(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255'
        ]);

        // ✅ حساب الرصيد الحالي
        $totalSalary = Salary::where('user_id', auth()->id())->sum('amount');
        $totalExpenses = Expense::where('user_id', auth()->id())->sum('amount');
        $balance = $totalSalary - $totalExpenses;

        // ✅ تحقق من كفاية الرصيد
        if ($balance < $request->amount) {
            return redirect()->route('expenses.add')
                ->with('error', 'لا يمكن إتمام العملية، لا يوجد رصيد كافي.');
        }

        // ✅ حفظ الدفعة
        Expense::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'notes' => $request->notes,
            'date' => now(),
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('expenses.add')->with('success', 'تمت إضافة الدفعة بنجاح.');
    }
    public function edit($id)
    {
        $expense = Expense::where('user_id', auth()->id())->findOrFail($id);
        $categories = Category::where('user_id', auth()->id())->get();

        return view('Expense.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',


        ]);

        $expense = Expense::where('user_id', auth()->id())->findOrFail($id);
        $expense->update([
            'amount' => $request->amount,
            'notes' => $request->notes,
            'category_id' => $request->category_id,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.add')->with('success', 'تم تعديل الدفعة بنجاح.');
    }

    public function Delete($id)
    {
        $expense = Expense::where('user_id', auth()->id())->findOrFail($id);
        $expense->delete();

        return redirect()->route('expenses.add')->with('success', 'تم حذف الدفعة بنجاح.');
    }

    public function showDashboard()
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

        return view('dashboard', compact('salaries', 'expenses'));
    }
}
