<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudentFee;

class FixStudentFeeBalances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fees:fix-balances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix student fee balances by recalculating them based on amount and amount_paid';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting to fix student fee balances...');

        $studentFees = StudentFee::all();
        $fixedCount = 0;

        foreach ($studentFees as $fee) {
            $correctBalance = $fee->amount - $fee->amount_paid;
            
            if ($fee->balance != $correctBalance) {
                $this->line("Fixing balance for Student Fee ID {$fee->id}: {$fee->balance} -> {$correctBalance}");
                
                $fee->balance = $correctBalance;
                
                // Also update status based on balance
                if ($correctBalance == 0) {
                    $fee->status = 'paid';
                } elseif ($fee->amount_paid > 0 && $correctBalance > 0) {
                    $fee->status = 'partial';
                } else {
                    $fee->status = 'pending';
                }
                
                $fee->save();
                $fixedCount++;
            }
        }

        $this->info("Fixed {$fixedCount} student fee balances out of {$studentFees->count()} total records.");
        
        return 0;
    }
}
