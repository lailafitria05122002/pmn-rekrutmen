<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Lamaran;

class VerifikasiBerkasMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lamaran;
    public $status;

    public function __construct(Lamaran $lamaran, $status)
    {
        $this->lamaran = $lamaran;
        $this->status = $status;
    }

    public function build()
    {
        $subject = $this->status === 'diterima' 
            ? 'Selamat! Berkas Anda Diterima - ' . config('app.name')
            : 'Pemberitahuan Status Berkas - ' . config('app.name');

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject($subject)
                    ->view('emails.verifikasi-berkas')
                    ->with([
                        'lamaran' => $this->lamaran,
                        'status' => $this->status,
                        'companyName' => 'PT. Putra Maga Nanditama'
                    ]);
    }
}