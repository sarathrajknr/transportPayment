<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vehicle;
use App\Models\User;
use Carbon\Carbon;
use App\Notifications\VehicleExpiryNotification;

class SeedTestVehicle extends Command
{
    protected $signature = 'seed:test-vehicle';
    protected $description = 'Send test expiry notifications using real vehicle data';

    public function handle()
    {
        // Get admin user (you can filter by role if needed)
        $user = User::where('role', 'admin')->first();

        if (!$user) {
            $this->error('❌ No admin user found.');
            return;
        }

        $vehicles = Vehicle::all();
        $now = Carbon::now();

        $count = 0;

        foreach ($vehicles as $vehicle) {
            // Example: notify if insurance expires within 7 days
            if ($vehicle->insuranceToDate && Carbon::parse($vehicle->insuranceToDate)->diffInDays($now, false) <= 7) {
                $user->notify(new VehicleExpiryNotification($vehicle, 'Insurance', $vehicle->insuranceToDate));
                $count++;
            }

            // You can add more checks for fitness, permit, etc.
            if ($vehicle->fitnessToDate && Carbon::parse($vehicle->fitnessToDate)->diffInDays($now, false) <= 7) {
                $user->notify(new VehicleExpiryNotification($vehicle, 'Fitness', $vehicle->fitnessToDate));
                $count++;
            }
        }

        $this->info("✅ Sent $count notifications from real vehicle data.");
    }
}
