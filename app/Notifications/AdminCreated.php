<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminCreated extends Notification
{
    use Queueable;

    protected $password;
    /**
     * Create a new notification instance.
     */
    public function __construct($password)
    {
        $this->password = $password;

    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Admin Account Has Been Created')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('An admin account has been created for you.')
            ->line('Email: ' . $notifiable->email)
            ->line('Password: ' . $this->password)
            ->action('Login Now', url('/login'))
            ->line('Please change your password after login.');
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'New Admin Account',
            'message' => 'An admin account was created for you. Check your email for login credentials.',
        ];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'New Admin Account',
            'message' => 'An admin account has been created for you.',
        ];
    }

}
