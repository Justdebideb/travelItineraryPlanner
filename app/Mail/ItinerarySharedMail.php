<?php

namespace App\Mail;

use App\Models\Itinerary;
use App\Models\User;
use App\Models\ItineraryShare;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ItinerarySharedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Itinerary $itinerary,
        public User $sharedWith,
        public ItineraryShare $share
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->itinerary->user->name} shared an itinerary with you!",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.itinerary-shared',
        );
    }
}
