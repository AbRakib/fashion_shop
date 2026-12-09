<?php

namespace Database\Seeders;

use App\Models\Accounting\Account;
use Illuminate\Database\Seeder;

class AccountingSeeder extends Seeder
{
    public function run()
    {
        $accounts = [
            ['name' => 'Cash on Hand', 'type' => Account::TYPE_CASH_BANK, 'slug' => 'cash-on-hand', 'account_no' => '101', 'is_default' => 1],
            ['name' => 'Accounts Receivable', 'type' => Account::TYPE_RECEIVABLE, 'slug' => 'accounts-receivable', 'account_no' => '201', 'is_default' => 1],
            ['name' => 'Accounts Payable', 'type' => Account::TYPE_PAYABLE, 'slug' => 'accounts-payable', 'account_no' => '301', 'is_default' => 1],
            ['name' => 'Sales', 'type' => Account::TYPE_SALES, 'slug' => 'sales', 'account_no' => '401', 'is_default' => 1],
            ['name' => 'Sales Return', 'type' => Account::TYPE_SALES_RETURN, 'slug' => 'sales-return', 'account_no' => '402', 'is_default' => 1],
            ['name' => 'Inventory', 'type' => Account::TYPE_INVENTORY, 'slug' => 'inventory', 'account_no' => '501', 'is_default' => 1],
            ['name' => 'COGS', 'type' => Account::TYPE_COGS, 'slug' => 'cogs', 'account_no' => '601', 'is_default' => 1],
            ['name' => 'Sales Return COGS', 'type' => Account::TYPE_SALES_RETURN_COGS, 'slug' => 'sales-return-cogs', 'account_no' => '602', 'is_default' => 1],
            ['name' => 'Operating Expense', 'type' => Account::TYPE_EXPENSE, 'slug' => 'operating-expense', 'account_no' => '701', 'is_default' => 1],
            ['name' => 'Delivery Charge Expense', 'type' => Account::TYPE_EXPENSE, 'slug' => 'delivery-charge-expense', 'account_no' => '702', 'is_default' => 1],
            ['name' => 'Other Income', 'type' => Account::TYPE_INCOME, 'slug' => 'other-income', 'account_no' => '801', 'is_default' => 1],
            ['name' => "Owner's Investment", 'type' => Account::TYPE_OWNER_EQUITY, 'slug' => 'owners-investment', 'account_no' => '901', 'is_default' => 1],
            ['name' => 'Owner Drawings', 'type' => Account::TYPE_OWNER_EQUITY, 'slug' => 'owner-drawings', 'account_no' => '902', 'is_default' => 0],
        ];

        foreach ($accounts as $account) {
            Account::updateOrCreate(
                ['slug' => $account['slug']],
                [
                    'name' => $account['name'],
                    'type' => $account['type'],
                    'account_no' => $account['account_no'],
                    'opening_balance' => 0,
                    'available_balance' => 0,
                    'is_default' => $account['is_default'],
                    'status' => Account::STATUS_ACTIVE,
                    'created_at' => now(),
                    'created_by' => 1,
                    'updated_at' => now(),
                    'updated_by' => 1,
                ]
            );
        }

        $this->command->info('Simplified accounting accounts seeded successfully!');
    }
}
