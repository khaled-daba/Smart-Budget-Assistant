<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduledPayment;

class PaymentController extends Controller
{
    public function viewScheduledPayments()
    {
        $scheduledPayments = ScheduledPayment::where('user_id', auth()->id())
            ->orderBy('payment_date')
            ->get();

        return view('Payments.Schedule', compact('scheduledPayments'));
    }

    public function postScheduledPayment(Request $request)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        ScheduledPayment::create([
            'user_id' => auth()->id(),
            'payment_date' => $request->payment_date,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return redirect()->route('payments.viewScheduledPayments')
            ->with('success', __('payments.success_message'));
    }

    public function editScheduledPayment($id)
    {
        $payment = ScheduledPayment::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('payments.edit', compact('payment'));
    }

    public function updateScheduledPayment(Request $request, $id)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $payment = ScheduledPayment::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $payment->update([
            'payment_date' => $request->payment_date,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return redirect()->route('payments.viewScheduledPayments')->with('success', 'تم تحديث الدفعة بنجاح');
    }

    public function deleteScheduledPayment($id)
    {
        $payment = ScheduledPayment::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $payment->delete();

        return redirect()->route('payments.viewScheduledPayments')->with('success', 'تم حذف الدفعة بنجاح');
    }
}
