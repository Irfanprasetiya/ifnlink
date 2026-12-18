<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $otp)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi OTP Omzetly.id',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: "
                <div style='font-family: sans-serif; padding: 20px;'>
                    <h2>Verifikasi Email Omzetly.id</h2>
                    <p>Gunakan kode OTP berikut untuk melanjutkan ke pembayaran paket Anda:</p>
                    <h1 style='letter-spacing: 6px; color: #2563eb;'>{$this->otp}</h1>
                    <p>Kode ini berlaku selama <strong>5 menit</strong>. Jangan bagikan kepada siapa pun.</p>
                </div>
            "
        );
    }
}