<?php

namespace App\Http\Controllers;

use App\Models\MilkDelivery;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\DataTables\Admin\MilkDeliveryDataTable;
use Carbon\Carbon;
class MilkDeliveryController extends Controller
{
public function index(MilkDeliveryDataTable  $dataTable)
{
return $dataTable->render('admin.deliveries.index');
}

public function create()
{
$customers = Customer::where('active', true)->get();
return view('admin.deliveries.create', compact('customers'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'date' => 'required|date',
        'litres' => 'nullable|numeric|min:0', // allow litres to be nullable
        'status' => 'required|in:delivered,skipped,extra,less',
    ]);

    
    $customer = \App\Models\Customer::findOrFail($validated['customer_id']);

    if (empty($validated['litres'])) {
        $validated['litres'] = $customer->default_quantity ?? 0;
    }

    \App\Models\MilkDelivery::create($validated);

    return redirect()->route('admin.deliveries.index')->with('success', 'Milk delivery added successfully.');
}


public function show(MilkDelivery $delivery)
{
return view('admin.deliveries.show', compact('delivery'));
}


public function edit(MilkDelivery $delivery)
{
    $customers = Customer::where('active', true)->get();
    return view('admin.deliveries.edit', compact('delivery', 'customers'));
}

public function update(Request $request, MilkDelivery $delivery)
{
$validated = $request->validate([
'customer_id' => 'required|exists:customers,id',
'date' => 'required|date',
'litres' => 'nullable|numeric|min:0',   
'status' => 'required|in:delivered,skipped,extra',
]);

$delivery->update($validated);
flashSuccess('Milk Delivery updated Successfully');
return redirect()->route('admin.deliveries.index');
}

public function updateStatus(Request $request, MilkDelivery $delivery)
{

    $validated = $request->validate([
        'status' => 'required|in:extra,less,delivered',
        'litres' => 'nullable|numeric|min:0',
        'note' => 'nullable|string|max:255',
    ]);

    $delivery->status = $validated['status'];

    $customerName = $delivery->customer->name ?? 'unknown customer';

    if (in_array($validated['status'], ['extra', 'less']) && isset($validated['litres'])) {
        $delivery->litres = $validated['litres'];
    }

    if ($validated['status'] === 'skipped') {
        $delivery->note = 'Today is skipped by ' . $customerName;
    } elseif ($validated['status'] === 'less') {
        $delivery->note = 'Delivered less to ' . $customerName;
    } elseif (!empty($validated['note'])) {
        $delivery->note = $validated['note'];
    }

    $delivery->save();

    return response()->json(['message' => 'Milk Delivery updated successfully.']);
}


public function updateFromLink(Request $request)
{
    $validated = $request->validate([
        'customer' => 'required|exists:customers,id',
        'is_delivered' => 'required|in:skipped',
        'date' => 'required|date',
        'litres' => 'nullable|numeric',
    ]);

    $date = Carbon::parse($validated['date']);

    // Allow only current month
    if ($date->month !== now()->month || $date->year !== now()->year) {
        flashError('You can only skip deliveries within the current month.');
        return back();
    }

    $delivery = MilkDelivery::where('customer_id', $validated['customer'])
        ->whereDate('date', $date)
        ->first();

    if (!$delivery) {
        flashError('Delivery entry not found for the selected date.');
        return back();
    }

    // ✅ Properly check current status
    if ($delivery->status === 'skipped') {
        flashError("Delivery already marked as skipped for {$delivery->date->format('d M Y')}.");
        return back();
    }

    // ✅ Update to skipped
    $delivery->status = 'skipped';
    $delivery->litres = 0;

    $customerName = $delivery->customer->name ?? 'Customer';
    $delivery->notes = "$customerName skipped the milk on " . $date->format('d M Y');
    $delivery->save();

    flashSuccess('Delivery marked as skipped.');
    return back();
}




public function destroy(MilkDelivery $delivery)
{
$delivery->delete();
return redirect()->route('admin.deliveries.index')->with('success', 'Milk delivery deleted successfully.');
}
}