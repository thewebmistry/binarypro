<?php

namespace App\Console\Commands;

use App\Services\RankService;
use Illuminate\Console\Command;

class EvaluateRanksCommand extends Command
{
    protected $signature = 'binary:evaluate-ranks';
    protected $description = 'Evaluate rank achievements and award rank bonuses for eligible members';

    public function handle(RankService $rankService): int
    {
        $this->info("Evaluating member ranks...");
        $count = $rankService->evaluateAllRanks();
        $this->info("Rank evaluation completed. Total promotions: {$count}");

        return Command::SUCCESS;
    }
}
