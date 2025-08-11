<?php

namespace Database\Seeders;

use App\Models\MilkDelivery;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MilkDeliverySeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();

        foreach ($customers as $customer) {
            for ($i = 0; $i < 10; $i++) {
                $date = Carbon::now()->subDays($i)->toDateString();

                // Skip if already exists due to unique constraint
                if (MilkDelivery::where('customer_id', $customer->id)->where('date', $date)->exists()) {
                    continue;
                }

                MilkDelivery::create([
                    'customer_id' => $customer->id,
                    'date' => $date,
                    'liters' => 5 ,
                    'status' => collect(['auto', 'manual', 'skipped', 'extra'])->random(),
                    'notes' => fake()->optional()->sentence(),
                ]);
            }
        }
    }
}