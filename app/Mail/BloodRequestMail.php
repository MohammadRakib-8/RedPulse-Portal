<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\BloodRequest;

class BloodRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bloodRequest;

    public function __construct(BloodRequest $bloodRequest)
    {
        $this->bloodRequest = $bloodRequest;
    }

    public function build()
    {
        return $this->subject('Urgent Blood Request')
                    ->view('emails.blood_request');
    }
}
