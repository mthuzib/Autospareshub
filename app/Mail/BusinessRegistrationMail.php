<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BusinessRegistrationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $business;
    public $password;
    public $email;

    public function __construct($business, $password, $email)
    {
        $this->business = $business;
        $this->password = $password;
        $this->email = $email;
    }

    public function build()
    {
        return $this->view('emails.business-registration')
            ->subject('Welcome! Your Business Account Credentials')
            ->with([
                'businessName' => $this->business->name,
                'email' => $this->email,
                'password' => $this->password,
            ]);
    }
}
