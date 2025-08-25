<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class VerifikasiBerkasNotification extends Notification
{
    use Queueable;

    protected $status;

    public function __construct($status)
    {
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $subject = $this->status == 'diterima' ? 'Berkas Anda Diterima' : 'Berkas Anda Ditolak';

        $message = $this->status == 'diterima' ?
            'Selamat! Berkas lamaran pekerjaan Anda telah diterima oleh admin HRGA.' :
            'Mohon maaf, berkas lamaran pekerjaan Anda ditolak. Silakan lengkapi kembali berkas Anda dan coba lagi.';

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Halo ' . $notifiable->nama)
            ->line($message)
            ->line('Terima kasih sudah melamar di perusahaan kami.');
    }
}
