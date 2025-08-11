<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\DataTables\Admin\BillDataTable;

class BillController extends Controller
{
    public function index(BillDataTable $dataTable)
    {
        return $dataTable->render('admin.bills.index');
    }

    public function create()
    {
        $customers = Customer::all();
        return view('admin.bills.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'total_qty' => 'required|numeric',
            'rate' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'previous_due' => 'nullable|numeric',
            'paid_amount' => 'required|numeric',
            'bill_type' => 'required|in:weekly,monthly',
            'note' => 'nullable|string'
        ]);

        $data['previous_due'] = $data['previous_due'] ?? 0;
        $data['balance'] = ($data['total_amount'] + $data['previous_due']) - $data['paid_amount'];
        $data['generated_at'] = now();

        $bill = Bill::create($data);

        // Automatically create payment record
        if ($data['paid_amount'] > 0) {
            Payment::create([
                'customer_id' => $data['customer_id'],
                'bill_id' => $bill->id,
                'paid_amount' => $data['paid_amount'],
                'remaining_amount' => $data['balance'],
                'note' => $data['note'] ?? 'Initial bill payment',
            ]);
        }

        return redirect()->route('bills.index')->with('success', 'Bill created');
    }

    public function show(Bill $bill)
    {
        $bill->load('customer');
        return view('admin.bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $customers = Customer::all();
        return view('admin.bills.edit', compact('bill', 'customers'));
    }

    public function update(Request $request, Bill $bill)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'total_qty' => 'required|numeric',
            'rate' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'previous_due' => 'nullable|numeric',
            'paid_amount' => 'required|numeric',
            'bill_type' => 'required|in:weekly,monthly',
            'note' => 'nullable|string'
        ]);

        $data['previous_due'] = $data['previous_due'] ?? 0;
        $data['balance'] = ($data['total_amount'] + $data['previous_due']) - $data['paid_amount'];

        $bill->update($data);

        // Automatically create payment record on update if needed
        if ($data['paid_amount'] > 0) {
            Payment::updateOrCreate(
                ['bill_id' => $bill->id, 'customer_id' => $data['customer_id']],
                [
                    'paid_amount' => $data['paid_amount'],
                    'remaining_amount' => $data['balance'],
                    'note' => $data['note'] ?? 'Updated bill payment',
                ]
            );
        }

        return redirect()->route('bills.index')->with('success', 'Bill updated');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return back()->with('success', 'Bill deleted');
    }
}
