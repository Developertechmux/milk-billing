<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\MilkDelivery;
use App\Models\Bill;
use App\Models\Setting;
use Carbon\Carbon;

class GenerateMonthlyBilling extends Command
{
    protected $signature = 'billing:monthly';
    protected $description = 'Generate monthly milk bills for customers';

    public function handle()
    {
        $this->info('Running monthly billing...');
        $customers = Customer::where('bill_type', 'monthly')->get();

        foreach ($customers as $customer) {
            $this->generateMonthlyBill($customer);
        }

        $this->info('Monthly billing complete.');
    }

    protected function generateMonthlyBill($customer)
    {
        $cycleDay = $customer->billing_cycle_day ?? 1;
        $today = now();

        $endDate = $today->copy()->startOfDay()
            ->subDays($today->day < $cycleDay ? $today->day + (30 - $cycleDay) : $today->day - $cycleDay)
            ->addDays($cycleDay - 1);

        $startDate = $endDate->copy()->subMonth()->addDay();

        $alreadyExists = Bill::where('customer_id', $customer->id)
            ->where('start_date', $startDate->toDateString())
            ->where('end_date', $endDate->toDateString())
            ->exists();

        if ($alreadyExists) {
            $this->warn("Bill already exists for customer {$customer->id}");
            return;
        }

        $this->createBill($customer, $startDate, $endDate);
    }

    protected function createBill($customer, $startDate, $endDate)
    {
        $defaultQty = $customer->default_quantity;
        $rate = Setting::where('key', 'default_milk_rate')->first()->value;

        $deliveries = MilkDelivery::where('customer_id', $customer->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $skipped = $deliveries->where('status', 'skipped')->count();
        $extra = $deliveries->where('status', 'extra')->sum(fn($d) => max(0, $d->liters - $defaultQty));
        $less = $deliveries->where('status', 'less')->sum(fn($d) => max(0, $defaultQty - $d->liters));

        $days = $startDate->diffInDays($endDate) + 1;
        $baseQty = $days * $defaultQty;
        $actualQty = $baseQty - ($skipped * $defaultQty) + $extra - $less;
        $totalAmount = round($actualQty * $rate, 2);

$previousBill = Bill::where('customer_id', $customer->id)
    ->latest('end_date')
    ->first();

$previousDue = 0;

if ($previousBill) {
    $totalPaid = \App\Models\Payment::where('customer_id', $customer->id)
        ->where('bill_id', $previousBill->id)
        ->sum('paid_amount');

    $previousDue = max(0, $previousBill->total_payable - $totalPaid);
}

$totalPayable = $totalAmount + $previousDue;

Bill::create([
    'customer_id'           => $customer->id,
    'start_date'            => $startDate->toDateString(),
    'end_date'              => $endDate->toDateString(),
    'total_delivered_litres'=> $actualQty,
    'default_quantity'      => $defaultQty,
    'total_skipped'         => $skipped,
    'total_extra_litres'    => $extra,
    'total_less_litres'     => $less,
    'bill_amount'           => $totalAmount,
    'previous_due'          => $previousDue,
    'total_payable'         => $totalPayable,
    'billing_type'          => 'monthly',
]);

        $this->info("Created monthly bill for customer ID {$customer->id}");
    }
}
