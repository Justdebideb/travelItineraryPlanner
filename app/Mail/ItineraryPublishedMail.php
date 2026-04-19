<?php

namespace App\Mail;

use App\Models\Itinerary;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ItineraryPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $itinerary;

    public function __construct(Itinerary $itinerary)
    {
        $this->itinerary = $itinerary;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Itinerary Has Been Published!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.itinerary-published',
        );
    }
}
