<?php

namespace App\Notifications;

use App\Models\Meeting;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Notifikasi email yang dikirim ketika meeting baru dibuat.
 */
class NewMeetingNotification extends Notification
{
    /**
     * Menerima instance meeting yang akan diinformasikan.
     */
    public function __construct(protected Meeting $meeting)
    {
        //
    }

    /**
     * Menentukan kanal pengiriman notifikasi.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Menyusun konten email yang dikirim ke pengguna.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Meeting Baru Telah Dibuat')
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Meeting baru telah dibuat dengan detail berikut:')
            ->line('Judul: ' . $this->meeting->title)
            ->line('Tanggal: ' . Carbon::parse($this->meeting->meeting_date)->translatedFormat('d F Y'))
            ->line('Waktu: ' . Carbon::parse($this->meeting->start_time)->format('H:i') . ' - ' . Carbon::parse($this->meeting->end_time)->format('H:i'))
            ->action('Lihat Detail Meeting', route('meetings.show', $this->meeting->id))
            ->line('Terima kasih telah menggunakan aplikasi kami!');
    }

    /**
     * Menyediakan bentuk array dari notifikasi (misal untuk database).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'meeting_id' => $this->meeting->id,
            'meeting_name' => $this->meeting->title,
            'meeting_date' => $this->meeting->meeting_date,
            'start_time' => $this->meeting->start_time,
            'end_time' => $this->meeting->end_time,
        ];
    }
}
