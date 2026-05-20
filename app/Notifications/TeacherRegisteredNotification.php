<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Đăng ký giáo viên - Chờ duyệt | ' . config('app.name'))
            ->greeting('Xin chào ' . $notifiable->name . ',')
            ->line('Bạn đã đăng ký thành công tài khoản giáo viên tại hệ thống ' . config('app.name') . '.')
            ->line('Tài khoản hiện đang ở trạng thái **Chờ duyệt**. Hiệu trưởng sẽ kiểm tra và kích hoạt tài khoản.')
            ->line('Bạn sẽ nhận được email thông báo ngay khi tài khoản được duyệt và có thể đăng nhập.')
            ->line('Email đăng ký: ' . $notifiable->email)
            ->salutation('Trân trọng,' . PHP_EOL . config('app.name'));
    }
}
