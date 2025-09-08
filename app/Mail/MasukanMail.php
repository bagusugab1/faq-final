<?php

namespace App\Mail;

use App\Models\Masukan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MasukanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $masukan;

    /**
     * Create a new message instance.
     */
    public function __construct(Masukan $masukan)
    {
        $this->masukan = $masukan;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Masukan Baru dari Website')
            ->view('emails.masukan'); // ✅ pakai view khusus email
    }
}
