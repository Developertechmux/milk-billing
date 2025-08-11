<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionsController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('details.account')->latest()->paginate(15);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $accounts = Account::orderBy('name')->get();
        return view('admin.transactions.create', compact('accounts'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_date' => 'required|date',
            'voucher_type' => 'required|in:purchase,sale,payment,receipt',
            'narration' => 'nullable|string',
            'account_id' => 'required|exists:accounts,id', // main account
            'amount' => 'required|numeric|min:0.01'
        ]);

        DB::transaction(function () use ($data) {

            $prefixMap = [
                'sale' => 'SAL',
                'purchase' => 'PUR',
                'payment' => 'PAY',
                'receipt' => 'REC'
            ];
            $prefix = $prefixMap[$data['voucher_type']];

            $lastVoucher = Transaction::where('voucher_type', $data['voucher_type'])
                ->orderBy('id', 'desc')
                ->first();

            $nextNumber = $lastVoucher
                ? intval(substr($lastVoucher->voucher_no, 4)) + 1
                : 1;

            $voucherNo = $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $transaction = Transaction::create([
                'transaction_date' => $data['transaction_date'],
                'voucher_type' => $data['voucher_type'],
                'voucher_no' => $voucherNo,
                'narration' => $data['narration'] ?? null
            ]);


            $oppositeAccountMap = [
                'sale' => 6,     // Sales account ID
                'purchase' => 7, // Purchase account ID
                'payment' => 2,  // Cash/Bank account ID
                'receipt' => 1   // Cash/Bank account ID
            ];

            if (in_array($data['voucher_type'], ['sale', 'receipt'])) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'account_id' => $data['account_id'],
                    'debit' => $data['amount'],
                    'credit' => 0
                ]);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'account_id' => $oppositeAccountMap[$data['voucher_type']],
                    'debit' => 0,
                    'credit' => $data['amount']
                ]);
            } else {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'account_id' => $data['account_id'],
                    'debit' => 0,
                    'credit' => $data['amount']
                ]);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'account_id' => $oppositeAccountMap[$data['voucher_type']],
                    'debit' => $data['amount'],
                    'credit' => 0
                ]);
            }
        });

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction created successfully');
    }




    public function edit($id)
    {
        $transaction = Transaction::with('details')->findOrFail($id);
        $accounts = Account::orderBy('name')->get();
        return view('admin.transactions.edit', compact('transaction', 'accounts'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        $data = $request->validate([
            'transaction_date' => 'required|date',
            'voucher_type' => 'required|in:purchase,sale,payment,receipt',
            'narration' => 'nullable|string',
            'details' => 'required|array|min:2',
            'details.*.account_id' => 'required|exists:accounts,id',
            'details.*.debit' => 'required|numeric|min:0',
            'details.*.credit' => 'required|numeric|min:0'
        ]);

        DB::transaction(function () use ($transaction, $data) {
            $transaction->update([
                'transaction_date' => $data['transaction_date'],
                'voucher_type' => $data['voucher_type'],
                'narration' => $data['narration'] ?? null
            ]);

            // Delete old details and insert new ones
            $transaction->details()->delete();
            foreach ($data['details'] as $detail) {
                $detail['transaction_id'] = $transaction->id;
                TransactionDetail::create($detail);
            }
        });

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction updated successfully');
    }

    public function destroy($id)
    {
        Transaction::destroy($id);
        return redirect()->route('admin.transactions.index')->with('success', 'Transaction deleted successfully');
    }
}
