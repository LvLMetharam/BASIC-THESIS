<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donor;
use App\Models\Donation;

class RecomputeBloopyPoints extends Command
{
    protected $signature = 'bloopy:recompute-points {--per=50}';
    protected $description = 'Recompute bloopy_points for all donors from donations';

    public function handle()
    {
        $per = (int)$this->option('per');

        $this->info("Recomputing points at {$per} per donation...");
        Donor::chunk(200, function ($donors) use ($per) {
            foreach ($donors as $donor) {
                $count = Donation::where('donor_id', $donor->id)->count();
                $donor->bloopy_points = $count * $per;
                $donor->save();
                $this->line("Donor {$donor->id} -> {$donor->bloopy_points} pts");
            }
        });
        $this->info('Done.');
        return 0;
    }
}

