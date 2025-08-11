<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeliveryEntry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delivery-entry';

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
        // pseudo-logic inside artisan command
    $today = now()->toDateString();
    Customer::where('active', true)->each(function($customer) use ($today) {
    // Prevent duplicate logs
    $alreadyLogged = MilkDelivery::where('customer_id', $customer->id)->where('date', $today)->exists();
    if ($alreadyLogged) return;
    MilkDelivery::create([
        'customer_id' => $customer->id,
        'date' => $today,
        'status' => 'delivered', // default assumption
        'litres' => $customer->default_qty,
        'note' => null,
    ]);
});

    }
}