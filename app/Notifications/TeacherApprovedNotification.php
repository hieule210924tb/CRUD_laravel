<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tài khoản đã được duyệt | ' . config('app.name'))
            ->greeting('Xin chào ' . $notifiable->name . ',')
            ->line('Tài khoản giáo viên của bạn đã được hiệu trưởng duyệt.')
            ->action('Đăng nhập ngay', route('login'))
            ->line('Bạn có thể đăng nhập và bắt đầu quản lý lớp học của mình.')
            ->salutation('Trân trọng,' . PHP_EOL . config('app.name'));
    }
}
