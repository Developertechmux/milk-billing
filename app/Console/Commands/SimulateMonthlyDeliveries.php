<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\MilkDelivery;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

class SimulateMonthlyDeliveries extends Command
{
    protected $signature = 'simulate:monthly-deliveries {--month= : e.g. 2025-07}';
    protected $description = 'Simulate daily milk deliveries for a full month and optionally run monthly billing';

    public function handle(): void
    {
        $month = $this->option('month') ?? now()->format('Y-m');
        $start = Carbon::parse("{$month}-01")->startOfMonth();
        $end = (clone $start)->endOfMonth();

        $this->info("Simulating deliveries from {$start->toDateString()} to {$end->toDateString()}");

        $customers = Customer::where('active', true)->get();

        if ($customers->isEmpty()) {
            $this->warn("No active customers found.");
            return;
        }

        $statuses = ['delivered', 'skipped', 'extra', 'less'];

        while ($start <= $end) {
            foreach ($customers as $customer) {
                $status = $statuses[random_int(0, count($statuses) - 1)];

                $litres = match ($status) {
                    'delivered' => $customer->default_quantity,
                    'skipped' => 0,
                    'extra'    => $customer->default_quantity + rand(1, 2), // 1-2 liters extra
                    'less'     => max(0, $customer->default_quantity - rand(1, 2)),
                    default    => $customer->default_quantity,
                };

                MilkDelivery::updateOrCreate([
                    'customer_id' => $customer->id,
                    'date' => $start->toDateString(),
                ], [
                    'status' => $status,
                    'litres' => $litres,
                    'note' => "Simulated $status delivery",
                ]);
            }

            $start->addDay();
        }

        $this->info("✅ All deliveries inserted.");

        // Optionally trigger billing
        if ($this->confirm('Do you want to run monthly billing now?')) {
            Artisan::call('billing:monthly');
            $this->info("✅ Monthly billing command executed.");
        }
    }
}
