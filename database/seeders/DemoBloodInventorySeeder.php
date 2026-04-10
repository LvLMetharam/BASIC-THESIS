<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\BloodInventoryBatch;
use App\Models\HospitalBloodInventory;
use Illuminate\Support\Facades\DB;

class DemoBloodInventorySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $hospitals = [
            'Angono Hospital',
            'Binangonan Hospital',
            'Jalajala Hospital',
            'Montalban Hospital',
            'Morong Hospital',
        ];

        $bloodTypes = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

        DB::beginTransaction();

        try {
            // Clear old data
            BloodInventoryBatch::query()->delete();
            HospitalBloodInventory::query()->delete();

            foreach ($hospitals as $hospital) {
                foreach ($bloodTypes as $type) {

                    // random realistic values
                    $quantity = rand(2, 10);
                    $collectedAt = $now->copy()->subDays(rand(1, 10));
                    $expiryDate = $collectedAt->copy()->addDays(42);

                    // create batch
                    BloodInventoryBatch::create([
                        'hospital_name' => $hospital,
                        'blood_type'    => $type,
                        'quantity'      => $quantity,
                        'collected_at'  => $collectedAt,
                        'expiry_date'   => $expiryDate,
                        'status'        => 'available',
                        'donation_id'   => null,
                    ]);

                    // create summary
                    HospitalBloodInventory::create([
                        'hospital_name'   => $hospital,
                        'blood_type'      => $type,
                        'units_available' => $quantity,
                        'last_checked_at' => now(),
                        'expiry_date'     => $expiryDate,
                        'latitude'        => null,
                        'longitude'       => null,
                    ]);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}