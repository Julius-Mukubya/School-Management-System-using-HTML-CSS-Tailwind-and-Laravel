<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding expenses...');

        $admin = User::whereHas('roles', function($q) {
            $q->where('role_id', 1); // Admin role
        })->first();

        $expenses = [
            ['category' => 'Utilities', 'amount' => 150000, 'description' => 'Electricity bill for January'],
            ['category' => 'Salaries', 'amount' => 2500000, 'description' => 'Staff salaries for January'],
            ['category' => 'Maintenance', 'amount' => 75000, 'description' => 'Classroom repairs'],
            ['category' => 'Supplies', 'amount' => 120000, 'description' => 'Office stationery'],
            ['category' => 'Transport', 'amount' => 200000, 'description' => 'School bus fuel'],
            ['category' => 'Utilities', 'amount' => 85000, 'description' => 'Water bill for January'],
            ['category' => 'Maintenance', 'amount' => 45000, 'description' => 'Laboratory equipment repair'],
        ];

        foreach ($expenses as $expense) {
            Expense::create([
                'expense_category' => $expense['category'],
                'amount' => $expense['amount'],
                'date' => now()->subDays(rand(1, 60)),
                'description' => $expense['description'],
                'approved_by' => $admin->id,
                'status' => 'approved',
            ]);
        }

        $this->command->info('✓ Created ' . count($expenses) . ' expense records');
    }
}
