<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class verificationEmail extends Mailable
{
    use Queueable, SerializesModels;
    private $user;
    public function __construct(User $user)
    {
        $this->user = $user;
    }
    public function build()
    {
        return $this->subject("Verify Your Email adress")->view("dashboard.auth.email");
    }
}
