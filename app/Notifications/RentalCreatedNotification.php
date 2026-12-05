<?php

namespace App\Notifications;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentalCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $rental;

    public function __construct(Rental $rental)
    {
        $this->rental = $rental;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Rental is Ready')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your reservation has been converted to a rental.')
            ->line('Rental Details:')
            ->line('- Car: ' . $this->rental->car->brand . ' ' . $this->rental->car->model)
            ->line('- Start Date: ' . $this->rental->start_date->format('M d, Y'))
            ->line('- End Date: ' . $this->rental->end_date->format('M d, Y'))
            ->line('- Pickup Location: ' . $this->rental->pickup_location)
            ->line('- Total Amount: $' . number_format($this->rental->total_amount, 2))
            ->action('View Rental Details', route('user.rentals.show', $this->rental))
            ->line('Thank you for choosing our service!');
    }

    public function toArray($notifiable)
    {
        return [
            'rental_id' => $this->rental->id,
            'message' => 'Your reservation has been converted to a rental.',
            'car' => $this->rental->car->brand . ' ' . $this->rental->car->model,
            'start_date' => $this->rental->start_date->format('M d, Y'),
            'end_date' => $this->rental->end_date->format('M d, Y')
        ];
    }
} 