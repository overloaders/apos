<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class PruneActivityLogs extends Command
{
    protected $signature = 'logs:prune {--days=90 : Jumlah hari data log yang ingin dipertahankan}';

    protected $description = 'Menghapus activity logs yang lebih lama dari jumlah hari tertentu';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $deleted = ActivityLog::where('created_at', '<', $cutoff)->delete();

        $this->info("Berhasil menghapus {$deleted} activity logs yang lebih lama dari {$days} hari.");

        return Command::SUCCESS;
    }
}
