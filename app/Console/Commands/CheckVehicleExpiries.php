<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vehicle;
use App\Models\User;
use App\Notifications\VehicleExpiryNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckVehicleExpiries extends Command
{
    protected $signature = 'vehicles:check-expiry';
    protected $description = 'Send notifications 7 days before vehicle document expiries';

    public function handle()
    {
        $fields = [
            'insuranceToDate' => 'Insurance',
            'fitnessToDate' => 'Fitness',
            'taxToDate' => 'Tax',
            'permitToDate' => 'Permit',
            'pollutionToDate' => 'Pollution',
        ];

        $targetDate = Carbon::now()->addDays(7)->startOfDay();
        $vehicles = Vehicle::all();

        foreach ($vehicles as $vehicle) {
            foreach ($fields as $field => $label) {
                $expiryDate = $vehicle->$field;

                if ($expiryDate && Carbon::parse($expiryDate)->isSameDay($targetDate)) {
                    $emails = collect([
                        $vehicle->driver_email,
                        $vehicle->bus_coordinator_email,
                        'sayoojv24@gmail.com', // You can later move this to config('mail.admin_email')
                    ])->filter()->unique();

                    $usersToNotify = $emails
                        ->map(fn($email) => User::where('email', $email)->first())
                        ->filter();

                    foreach ($usersToNotify as $user) {
                        // 🐞 Debug Log (REMOVE IN PRODUCTION)
                        Log::info("Sending {$label} expiry to {$user->email} for vehicle {$vehicle->busNo}");

                        // 📩 Send Notification
                        $user->notify(new VehicleExpiryNotification($vehicle, $label, Carbon::parse($expiryDate)));
                    }
                }
            }
        }

        $this->info("✅ Notifications sent for vehicles expiring in 7 days.");
    }
}
