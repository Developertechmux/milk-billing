<?php

namespace App\Console\Commands;
use App\Models\Customer;
use App\Models\MilkDelivery;
use Illuminate\Console\Command;

class GenerateDailyMilkDeliveries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-daily-milk-deliveries';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
public function handle()
{
    $date = today();

    $customers = Customer::where('auto_delivery', true)
        ->where('active', true)
        ->where('default_quantity', '>', 0)
        ->get();

    foreach ($customers as $customer) {
        // Avoid duplicate entry
        if (!MilkDelivery::where('customer_id', $customer->id)->where('date', $date)->exists()) {
            MilkDelivery::create([
                'customer_id' => $customer->id,
                'date' => $date,
                'litres' => $customer->default_quantity,
                'status' => 'delivered',
            ]);
        }
    }

    $this->info('Daily milk deliveries created.');
}
}