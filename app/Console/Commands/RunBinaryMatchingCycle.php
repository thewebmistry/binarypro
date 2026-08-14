<?php

namespace App\Console\Commands;

use App\Services\CompensationService;
use Illuminate\Console\Command;

class RunBinaryMatchingCycle extends Command
{
    protected $signature = 'binary:run-matching {--date= : The cycle date (YYYY-MM-DD)}';
    protected $description = 'Execute binary pair matching commission cycle for active members';

    public function handle(CompensationService $compensationService): int
    {
        $date = $this->option('date');
        $this->info("Starting Binary Matching calculation cycle for date: " . ($date ?? 'Today'));

        $result = $compensationService->runBinaryMatchingCycle($date);

        $this->info("Cycle [{$result['cycle']}] completed.");
        $this->line("Members processed: {$result['processed']}");
        $this->line("Total Payout: \${$result['total_payout']}");

        return Command::SUCCESS;
    }
}
