<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Saving;
use Illuminate\Support\Facades\Auth;

class SavingController extends Controller
{
    // عرض صفحة الإدخار مع الجدول
    public function showSavings()
    {
        $savings = Saving::where('user_id', Auth::id())->latest()->get();
        return view('Saving.saving', compact('savings'));
    }

    // إضافة إدخار جديد
    public function addSaving(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        Saving::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'notes' => $request->notes,
            'approved_at' => now(),
        ]);

        return redirect()->route('savings.showSavings')->with('success', 'تمت إضافة الإدخار بنجاح');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $saving = Saving::where('user_id', Auth::id())->findOrFail($id);
        $saving->update([
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return redirect()->route('savings.showSavings')->with('success', 'تم تعديل الإدخار بنجاح');
    }

    public function Delete($id)
    {
        $expense = Saving::where('user_id', auth()->id())->findOrFail($id);
        $expense->delete();

        return redirect()->route('savings.showSavings')->with('success', 'تم حذف الدفعة بنجاح.');
    }
}
