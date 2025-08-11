<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountsTableSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['code'=>'1100','name'=>'Cash in Hand','type'=>'asset','normal_balance'=>'debit'],
            ['code'=>'1200','name'=>'Bank Account','type'=>'asset','normal_balance'=>'debit'],
            ['code'=>'1300','name'=>'Accounts Receivable – Customers','type'=>'asset','normal_balance'=>'debit'],
            ['code'=>'2100','name'=>'Accounts Payable – Suppliers','type'=>'liability','normal_balance'=>'credit'],
            ['code'=>'3100','name'=>'Owner’s Capital','type'=>'equity','normal_balance'=>'credit'],
            ['code'=>'4100','name'=>'Milk Sales','type'=>'revenue','normal_balance'=>'credit'],
            ['code'=>'5100','name'=>'Milk Purchases','type'=>'expense','normal_balance'=>'debit'],
            ['code'=>'5200','name'=>'Cost of Goods Sold','type'=>'expense','normal_balance'=>'debit'],
        ];

        foreach($accounts as $acc) {
            Account::create(array_merge($acc, ['opening_balance'=>0]));
        }
    }
}
