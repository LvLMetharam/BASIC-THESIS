<?php

namespace App\Observers;

use App\Models\Donation;
use App\Models\Donor;

class DonationObserver
{
    public function created(Donation $donation): void
    {
        $POINTS_PER_DONATION = 50;

        $donor = Donor::find($donation->donor_id);
        if ($donor) {
            $donor->increment('bloopy_points', $POINTS_PER_DONATION);
        }
    }
}

