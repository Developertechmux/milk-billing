<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bill;
use App\Models\Customer;
use Carbon\Carbon;

class BillSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();

        if ($customers->isEmpty()) {
            $this->command->warn('⚠️ No customers found. Please seed customers first.');
            return;
        }

        foreach (range(1, 20) as $i) {
            $customer = $customers->random();

            $from = Carbon::now()->subDays(rand(15, 60));
            $to = (clone $from)->addDays(rand(7, 30));
            $total_qty = rand(50, 200);
            $rate = rand(4, 8); // price per litre
            $total_amount = $total_qty * $rate;
            $previous_due = rand(0, 100);
            $paid_amount = rand(0, $total_amount + $previous_due);
            $balance = ($total_amount + $previous_due) - $paid_amount;

            Bill::create([
                'customer_id' => $customer->id,
                'from_date' => $from->toDateString(),
                'to_date' => $to->toDateString(),
                'total_qty' => $total_qty,
                'total_amount' => $total_amount,
                'previous_due' => $previous_due,
                'paid_amount' => $paid_amount,
                'balance' => $balance,
                'bill_type' => ['weekly', 'monthly'][rand(0, 1)],
                'generated_at' => now(),
            ]);
        }
    }
}