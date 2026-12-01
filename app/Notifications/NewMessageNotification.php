<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Message $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $body = $this->message->body;
        $excerpt = mb_strlen($body) > 500 ? mb_substr($body, 0, 500) . '…' : $body;

        $mail = (new MailMessage)
            ->subject('رسالة جديدة من فريق الدعم')
            ->greeting("مرحباً {$notifiable->name}")
            ->line('وصلتك رسالة جديدة:')
            ->line($excerpt);

        if ($this->message->attachments->isNotEmpty()) {
            $mail->line('المرفقات: ' . $this->message->attachments->count() . ' ملف (يمكنك تحميلها من داخل الموقع)');
        }

        return $mail
            ->action('عرض الرسالة', route('client.messages.index'))
            ->line('شكراً لاستخدامك نظام إدارة الطلبات.');
    }
}
