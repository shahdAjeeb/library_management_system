<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'كود تأكيد الحساب - تطبيق المكتبة',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: "<h3>مرحباً بك في تطبيق المكتبة</h3>
                         <p>كود تأكيد حسابك هو: <strong>{$this->otp}</strong></p>
                         <p>هذا الكود صالح لمدة 10 دقائق.</p>"
        );
    }
}
