<?php 

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable {
    use Queueable, SerializesModels;

    public function __construct(public string $code, public int $expiresMinutes){}

    public function build(): self {
        return $this->subject('Your password reset code')->view('emails.password-reset-code')->with([
            'code' => $this->code,
            'expiresMinutes' => $this->expiresMinutes,
        ]);
    }
}
