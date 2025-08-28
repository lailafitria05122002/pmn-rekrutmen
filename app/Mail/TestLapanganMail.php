<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class TestLapanganMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $type;
    public $customMessage;
    public $tanggalTes;
    public $nilai;
    public $statusLulus;
    public $tglTesPengalaman;

    public function __construct(User $user, string $type, string $message, $tanggalTes = null, $nilai = null, $tglTesPengalaman = null)
    {
        $this->user = $user;
        $this->type = $type;
        $this->customMessage = $message;
        $this->tanggalTes = $tanggalTes;
        $this->nilai = $nilai;
        $this->statusLulus = $nilai && $nilai >= 70 ? true : false;
        $this->tglTesPengalaman = $tglTesPengalaman;
    }

    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'lulus_tes_lapangan' => 'Selamat! Anda Lulus Tes Lapangan',
            'tidak_lulus_tes_lapangan' => 'Hasil Tes Lapangan - Tidak Lulus',
            'undangan_tes_lapangan' => 'Undangan Tes Lapangan',
            default => 'Notifikasi Tes Lapangan'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tes-lapangan',
            with: [
                'user' => $this->user,
                'type' => $this->type,
                'customMessage' => $this->customMessage,
                'tanggalTes' => $this->tanggalTes,
                'nilai' => $this->nilai,
                'statusLulus' => $this->statusLulus,
                'tglTesPengalaman' => $this->tglTesPengalaman,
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