<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BloodInventoryBatch;
use Illuminate\Support\Facades\DB;

class ExpireBloodBatches extends Command
{
    protected $signature = 'inventory:expire-blood';
    protected $description = 'Mark expired blood batches and sync hospital inventory summary';

    public function handle()
    {
        $today = now()->toDateString();

        // 1) Mark expired batches
        $expiredCount = BloodInventoryBatch::where('status', 'available')
            ->whereDate('expiry_date', '<', $today)
            ->update(['status' => 'expired']);

        // 2) Rebuild hospital summary inventory from available batches
        $groups = BloodInventoryBatch::select('hospital_name', 'blood_type')
            ->groupBy('hospital_name', 'blood_type')
            ->get();

        foreach ($groups as $group) {
            $availableBatches = BloodInventoryBatch::where('hospital_name', $group->hospital_name)
                ->where('blood_type', $group->blood_type)
                ->where('status', 'available')
                ->whereDate('expiry_date', '>=', $today)
                ->get();

            $totalUnits = $availableBatches->sum('quantity');

            $nearestExpiry = $availableBatches
                ->sortBy('expiry_date')
                ->first();

            DB::table('hospital_blood_inventory')->updateOrInsert(
                [
                    'hospital_name' => $group->hospital_name,
                    'blood_type' => $group->blood_type,
                ],
                [
                    'units_available' => $totalUnits,
                    'last_checked_at' => now(),
                    'expiry_date' => $nearestExpiry ? $nearestExpiry->expiry_date : null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $this->info("Expired batches updated: {$expiredCount}");
        $this->info("Hospital inventory summary synced.");

        return Command::SUCCESS;
    }
}