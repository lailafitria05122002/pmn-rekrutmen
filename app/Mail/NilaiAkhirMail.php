<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class NilaiAkhirMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $type;
    public $customMessage;
    public $tanggalInterview;
    public $nilai;
    public $statusLulus;

    public function __construct(User $user, string $type, string $message, $tanggalInterview = null, $nilai = null)
    {
        $this->user = $user;
        $this->type = $type;
        $this->customMessage = $message;
        $this->tanggalInterview = $tanggalInterview;
        $this->nilai = $nilai;
        $this->statusLulus = $nilai && $nilai >= 70 ? true : false;
    }

    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'lulus_interview' => 'Selamat! Anda Lulus Interview Final',
            'tidak_lulus_interview' => 'Hasil Interview Final - Tidak Lulus',
            'undangan_interview' => 'Undangan Interview Final',
            default => 'Notifikasi Interview Final'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.nilai-akhir',
            with: [
                'user' => $this->user,
                'type' => $this->type,
                'customMessage' => $this->customMessage,
                'tanggalInterview' => $this->tanggalInterview,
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