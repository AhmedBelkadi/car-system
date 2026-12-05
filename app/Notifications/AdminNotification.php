<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private $title;
    private $message;
    private $action;
    private $actionUrl;

    public function __construct($title, $message, $action = null, $actionUrl = null)
    {
        $this->title = $title;
        $this->message = $message;
        $this->action = $action;
        $this->actionUrl = $actionUrl;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject($this->title)
            ->line($this->message);

        if ($this->action && $this->actionUrl) {
            $mail->action($this->action, $this->actionUrl);
        }

        return $mail;
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'action' => $this->action,
            'action_url' => $this->actionUrl,
        ];
    }
} 