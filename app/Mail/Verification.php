<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class Verification extends BaseMailable
{
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->fromAddress,
            subject: 'Verification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'email.auth.verify-text',
            markdown: 'email.auth.verify',
            with: [
                'name' => sprintf('%s %s', $this->user->first_name, $this->user->last_name),
                'url' => sprintf('%s/auth/verify?token=%s', $this->frontendUrl, $this->userToken->token),
            ],
        );
    }
}
