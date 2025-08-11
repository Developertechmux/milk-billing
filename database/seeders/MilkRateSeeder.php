<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class MilkRateSeeder extends Seeder
{
    public function run(): void
    {
        Setting::set('default_milk_rate', 160); // You can change 100 to whatever rate
    }
}