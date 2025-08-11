<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\DataTables\Admin\CustomerDataTable;

class CustomerController extends Controller
{
public function index(CustomerDataTable $dataTable)
{
return $dataTable->render('admin.customers.index');
}

public function create()
{
return view(' admin.customers.create');
}

    public function store(Request $request)
    {
    $validated = $request->validate([
    'name' => 'required|string|max:255',
    'whatsapp' => ['nullable', 'regex:/^92\d{10,}$/'],
    'address' => 'nullable|string|max:500',
    'bill_type' => 'required|string',
    'default_quantity' => 'required|max:20',
    'active' => 'nullable|boolean',
    'billing_cycle_day' => 'required'
    ]);

    Customer::create($validated);
    flashSuccess('Customer Created Successfully');
    return redirect()->route('admin.customers.index');
    }

public function show(Customer $customer)
{
return view('admin.customers.show', compact('customer'));
}

public function edit(Customer $customer)
{
return view('admin.customers.edit', compact('customer'));
}

public function update(Request $request, Customer $customer)
{
$validated = $request->validate([
'name' => 'required|string|max:255',
'whatsapp' => ['nullable', 'regex:/^92\d{10,}$/'],
'address' => 'nullable|string|max:500',
'bill_type' => 'required|string',
'default_quantity' => 'required|max:20',
'active' => 'nullable|boolean',
'billing_cycle_day' => 'required'
]);

$customer->update($validated);
flashSuccess('Customer updated Successfully');
return redirect()->route('admin.customers.index');
}

public function destroy(Customer $customer)
{
$customer->delete();

flashSuccess('Customer Deleted Successfully');
return redirect()->route('  admin.customers.index');
}
}