<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountsController extends Controller
{
    public function index()
    {
        // Return all accounts
        return Account::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:asset,liability,equity,revenue,expense', // Could be 'asset', 'liability', 'equity', 'income', 'expense'
            'normal_balance' => 'required|in:debit,credit',
            'opening_balance' => 'required|numeric'
        ]);

        return Account::create($data);
    }

    public function show($id)
    {
        return Account::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $account = Account::findOrFail($id);

        $data = $request->validate([
            'code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'normal_balance' => 'required|in:debit,credit',
            'opening_balance' => 'required|numeric'
        ]);

        $account->update($data);

        return $account;
    }

    public function destroy($id)
    {
        Account::destroy($id);

        return response()->json(['message' => 'Deleted successfully']);
    }
}
