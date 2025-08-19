<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Carbon;

class VehicleExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $vehicle;
    protected $expiryType;
    protected $expiryDate;

    public function __construct($vehicle, $expiryType, $expiryDate)
    {
        $this->vehicle = $vehicle;
        $this->expiryType = $expiryType;
        $this->expiryDate = Carbon::parse($expiryDate);
    }

    public function via($notifiable)
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        $formattedDate = Carbon::parse($this->expiryDate)->format('d-m-Y');
        // Use environment-specific base URL for development
        $baseUrl = app()->environment('local') ? 'http://127.0.0.1:8000' : config('app.url');
        $url = $baseUrl . "/admin/vehicles/{$this->vehicle->id}";

        return (new MailMessage)
            ->subject("Vehicle {$this->expiryType} Expiry Alert")
            ->greeting("Hello {$notifiable->name},")
            ->line("Vehicle: {$this->vehicle->busNo}")
            ->line("{$this->expiryType} will expire on: " . $formattedDate)
            ->action('View Vehicle', $url) // Use $url instead of url()
            ->line('Please take necessary action.');
    }

    public function toArray($notifiable)
    {
        // Use environment-specific base URL for development
        $baseUrl = app()->environment('local') ? 'http://127.0.0.1:8000' : config('app.url');
        $url = $baseUrl . "/admin/vehicles/{$this->vehicle->id}";

        return [
            'title' => "Vehicle {$this->expiryType} Expiry Alert",
            'message' => "Vehicle {$this->vehicle->busNo} has {$this->expiryType} expiring on " . $this->expiryDate->format('d-m-Y'),
            'vehicle_id' => $this->vehicle->id,
            'bus_no' => $this->vehicle->busNo,
            'expiry_type' => $this->expiryType,
            'expiry_date' => $this->expiryDate->format('Y-m-d'),
            'url' => $url, // Use $url instead of url()
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
