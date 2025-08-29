<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use Carbon\Carbon;

class ApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $keputusan;
    public $alasan;
    public $tglCheckin;

    public function __construct(User $user, $keputusan, $alasan = null, $tglCheckin = null)
    {
        $this->user = $user;
        $this->keputusan = $keputusan;
        $this->alasan = $alasan;
        $this->tglCheckin = $tglCheckin;
    }

    public function build()
    {
        $subject = $this->keputusan === 'diterima' 
            ? 'Selamat! Anda Diterima Bekerja - ' . config('app.name')
            : 'Pemberitahuan Hasil Seleksi - ' . config('app.name');

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject($subject)
                    ->view('emails.approval')
                    ->with([
                        'user' => $this->user,
                        'keputusan' => $this->keputusan,
                        'alasan' => $this->alasan,
                        'tglCheckin' => $this->tglCheckin,
                        'companyName' => 'PT. Putra Maga Nanditama'
                    ]);
    }
}