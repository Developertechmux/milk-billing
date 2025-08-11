<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\MilkDelivery;
use Carbon\Carbon;

class SimulateWeeklyDeliveries extends Command
{
    protected $signature = 'simulate:weekly-deliveries {--customer_id=} {--liters=1.5}';
    protected $description = 'Simulate milk deliveries for a week (Saturday–Friday) for testing purposes';

    public function handle()
    {
        $liters = 1.5;
        $query = Customer::where('bill_type', 'weekly');

        if ($this->option('customer_id')) {
            $query->where('id', $this->option('customer_id'));
        }

        $customers = $query->get();

        if ($customers->isEmpty()) {
            $this->warn('No weekly customers found.');
            return;
        }

        foreach ($customers as $customer) {
            $billingDay = $customer->billing_cycle_day ?? 6; // default to Saturday
            $startDate = now()->previous($this->dayNameFromIndex($billingDay))->startOfDay();

            $this->info("Simulating for Customer ID: {$customer->id} ({$startDate->toDateString()} to {$startDate->copy()->addDays(6)->toDateString()})");

            for ($i = 0; $i < 7; $i++) {
                $date = $startDate->copy()->addDays($i)->toDateString();

                $exists = MilkDelivery::where('customer_id', $customer->id)
                    ->where('date', $date)
                    ->exists();

                if (!$exists) {
                    MilkDelivery::create([
                        'customer_id' => $customer->id,
                        'date' => $date,
                        'liters' => $liters,
                        'status' => 'delivered',
                    ]);

                    $this->line("  ✔ Delivery added for $date");
                } else {
                    $this->line("  ⚠ Delivery already exists for $date");
                }
            }
        }

        $this->info("Simulation complete.");
    }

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

        return $days[$index % 7];
    }
}
