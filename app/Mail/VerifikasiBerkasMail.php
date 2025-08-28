<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Carbon\Carbon;

class VerifikasiBerkasMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $status;
    public $catatan;
    public $tglTesLapangan;

    /**
     * Create a new message instance.
     *
     * @param User 
     * @param string 
     * @param string|null 
     * @param string|null 
     */
    public function __construct(User $user, $status, $catatan = null, $tglTesLapangan = null)
    {
        $this->user = $user;
        $this->status = $status;
        $this->catatan = $catatan;
        $this->tglTesLapangan = $tglTesLapangan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->status === 'diterima' 
            ? 'Selamat! Berkas Anda Diterima - ' . config('app.name')
            : 'Pemberitahuan Status Berkas - ' . config('app.name');

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject($subject)
                    ->view('emails.verifikasi-berkas')
                    ->with([
                        'user' => $this->user,
                        'status' => $this->status,
                        'catatan' => $this->catatan,
                        'tglTesLapangan' => $this->tglTesLapangan,
                        'companyName' => 'PT. Putra Maga Nanditama'
                    ]);
    }
}