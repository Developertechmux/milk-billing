<?php
namespace App\Http\Controllers;

use App\Models\MilkDelivery;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{

    
public function deliveryPivot(Request $request)
{
// Date range (last 7 days by default)
$startDate = Carbon::parse($request->start_date ?? now()->subDays(6))->startOfDay();
$endDate = Carbon::parse($request->end_date ?? now())->endOfDay();

// All dates in range
$dates = collect();
for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
$dates->push($date->toDateString());
}

// All customers with deliveries in date range
$customers = Customer::with(['deliveries' => function ($query) use ($startDate, $endDate) {
$query->whereBetween('date', [$startDate, $endDate]);
}])->get();

// Build pivot table
$pivotData = $customers->map(function ($customer) use ($dates) {
$row = [
'customer_id' => $customer->id,
'name' => $customer->name,
];

foreach ($dates as $date) {
$delivery = $customer->deliveries->first(function ($delivery) use ($date) {
return $delivery->date->toDateString() === $date;
});

if ($delivery) {
$row[$date] = $delivery->is_delivered === 'skipped' ? 'Skipped' : $delivery->litres;
} else {
$row[$date] = '-';
}
}

return $row;
});

return view('admin.reports.delivery-pivot', compact('pivotData', 'dates'));
}
}