<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SeatsClosed extends Mailable
{
    use Queueable, SerializesModels;

    public function build()
    {
        return $this->subject('Thanks for Visiting Us')
            ->view('admin-views.mail.closed');
    }
}
