<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\datatables\Admin\PaymentDataTable;
use App\Models\Setting;
use App\Models\Bill;

class PaymentController extends Controller
{
    public function index(PaymentDataTable $dataTable)
    {
        return $dataTable->render('admin.payments.index');
    }

    public function create()
    {
        $customers = Customer::all();
        return view('admin.payments.create', compact('customers'));
    }

   public function store(Request $request)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'bill_id' => 'required|exists:bills,id',
        'paid_amount' => 'required|numeric|min:0.01',
        'note' => 'nullable|string',
    ]);

    $bill = Bill::findOrFail($request->bill_id);
    $paid = $request->paid_amount;
    // Sum of previous payments for this bill
    $totalPreviouslyPaid = Payment::where('bill_id', $bill->id)->sum('paid_amount');
    $remaining = max(0, $bill->total_payable - ($totalPreviouslyPaid + $paid));
Payment::create([
    'customer_id' => $request->customer_id,
    'bill_id' => $bill->id, // ✅ Correct: Only the ID is stored
    'paid_amount' => $paid,
    'remaining_amount' => $remaining,
    'note' => $request->note,
]);


    return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully.');
}
    public function edit(Payment $payment)
    {
        $customers = Customer::all();
        return view('admin.payments.edit', compact('payment', 'customers'));
    }

    public function update(Request $request, Payment $payment)
{
    $request->validate([
        'paid_amount' => 'required|numeric|min:0.01',
    ]);

    $paid = $request->paid_amount;
    $bill = $payment->bill;

    $otherPayments = Payment::where('bill_id', $bill->id)
        ->where('id', '!=', $payment->id)
        ->sum('paid_amount');

    $remaining = max(0, $bill->total_payable - ($otherPayments + $paid));

    $payment->update([
        'paid_amount' => $paid,
        'remaining_amount' => $remaining,
    ]);

    return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
}   


public function getBillsByCustomer($id)
{
    $bills = \App\Models\Bill::where('customer_id', $id)
        ->orderByDesc('created_at')
        ->get()
        ->map(function ($bill) {
            $paid = $bill->payments()->sum('paid_amount');
            $remaining = (float) $bill->total_payable - $paid;

            return [
                'id' => $bill->id,
                'start_date' => $bill->start_date,
                'end_date' => $bill->end_date,
                'total_payable' => (float) $bill->total_payable,
                'paid_so_far' => (float) $paid,
                'remaining' => round($remaining, 2),
                'is_fully_paid' => $remaining <= 0,
            ];
        });

    return response()->json($bills);
}




    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success', 'Payment deleted.');
    }
}