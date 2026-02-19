<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\StudentFee;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Seeding payments...');

        $studentFees = StudentFee::where('amount_paid', '>', 0)->get();
        $bursar = User::whereHas('roles', function($q) {
            $q->where('role_id', 4); // Bursar role
        })->first();
        
        $count = 0;

        foreach ($studentFees as $studentFee) {
            // Create payment record for paid/partial fees
            Payment::create([
                'student_id' => $studentFee->student_id,
                'student_fee_id' => $studentFee->id,
                'amount_paid' => $studentFee->amount_paid,
                'payment_date' => now()->subDays(rand(1, 60)),
                'payment_method' => $this->getRandomPaymentMethod(),
                'transaction_id' => 'TXN' . strtoupper(uniqid()),
                'reference_number' => 'REF' . rand(100000, 999999),
                'received_by' => $bursar ? $bursar->id : 1,
                'notes' => 'Payment received',
            ]);
            $count++;
        }

        $this->command->info("✓ Created {$count} payment records");
    }

    private function getRandomPaymentMethod()
    {
        $methods = ['cash', 'bank_transfer', 'mobile_money', 'cheque', 'card'];
        return $methods[array_rand($methods)];
    }
}
