<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\MilkDelivery;
use App\Models\Payment;
use App\Models\Setting;
use Carbon\Carbon;

class GenerateWeeklyBilling extends Command
{
    protected $signature = 'billing:weekly';
    protected $description = 'Generate weekly milk payments for customers';

    protected function dayNameFromIndex($index)
{
    $days = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    return $days[$index % 7]; // prevent out of range
}

    public function handle()
    {
        $this->info('Running weekly billing...');
        $customers = Customer::where('bill_type', 'weekly')->get();

        foreach ($customers as $customer) {
            $this->generateWeeklyBill($customer);
        }

        $this->info('Weekly billing complete.');
    }

protected function generateWeeklyBill($customer)
{
    // Default to Saturday (6) if not set
    $billingDay = $customer->billing_cycle_day ?? 6;

    // Get the previous occurrence of that billing start day (e.g., Saturday)
    $startDate = now()->copy()->previous($this->dayNameFromIndex($billingDay));
    $endDate = $startDate->copy()->addDays(6); // Weekly = 7 days total

    $alreadyExists = Payment::where('customer_id', $customer->id)
        ->where('start_date', $startDate->toDateString())
        ->where('end_date', $endDate->toDateString())
        ->exists();

    if ($alreadyExists) {
        $this->warn("Weekly bill already exists for customer {$customer->id}");
        return;
    }

    $this->createPayment($customer, $startDate, $endDate);
}



    protected function createPayment($customer, $startDate, $endDate)
    {
        $defaultQty = $customer->default_quantity;
        $rate = Setting::where('key' , 'default_milk_rate')->first()->value;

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

        Payment::create([
            'customer_id' => $customer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_skipped' => $skipped,
            'total_extra' => $extra,
            'total_less' => $less,
            'customer_default_quantity' => $defaultQty,
            'rate_per_liter' => $rate,
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'payment_type' => 'weekly',
        ]);

        $this->info("Created weekly payment for customer ID {$customer->id}");
    }
}
