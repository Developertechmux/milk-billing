<?php

namespace App\Http\Controllers;

use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class TransactionDetailsController extends Controller
{
    public function index()
    {
        return TransactionDetail::with(['transaction', 'account'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'account_id' => 'required|exists:accounts,id',
            'debit' => 'required|numeric',
            'credit' => 'required|numeric'
        ]);
        return TransactionDetail::create($data);
    }

    public function show($id)
    {
        return TransactionDetail::with(['transaction', 'account'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $detail = TransactionDetail::findOrFail($id);
        $detail->update($request->only(['transaction_id', 'account_id', 'debit', 'credit']));
        return $detail;
    }

    public function destroy($id)
    {
        TransactionDetail::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
