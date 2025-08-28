<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class TestPengalamanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $type;
    public $customMessage;
    public $tanggalTes;
    public $nilai;
    public $statusLulus;

    public function __construct(User $user, string $type, string $message, $tanggalTes = null, $nilai = null)
    {
        $this->user = $user;
        $this->type = $type;
        $this->customMessage = $message;
        $this->tanggalTes = $tanggalTes;
        $this->nilai = $nilai;
        $this->statusLulus = $nilai && $nilai >= 70 ? true : false;
    }

    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'lulus_tes_pengalaman' => 'Selamat! Anda Lulus Tes Pengalaman',
            'tidak_lulus_tes_pengalaman' => 'Hasil Tes Pengalaman - Tidak Lulus',
            'undangan_tes_pengalaman' => 'Undangan Tes Pengalaman',
            default => 'Notifikasi Tes Pengalaman'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tes-pengalaman',
            with: [
                'user' => $this->user,
                'type' => $this->type,
                'customMessage' => $this->customMessage,
                'tanggalTes' => $this->tanggalTes,
                'nilai' => $this->nilai,
                'statusLulus' => $this->statusLulus,
                'companyName' => config('MAIL_FROM_NAME', 'PT.Putra Maga Nanditama'),
                'companyEmail' => config('mail.from.address', 'hr.putramadananditama@gmail.com'),
                'companyPhone' => '+62 0834-1234-5678',
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}