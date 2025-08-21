<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class MagicLink extends BaseMailable
{
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->fromAddress,
            subject: 'Log in',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'email.auth.magic-link-text',
            markdown: 'email.auth.magic-link',
            with: [
                'name' => sprintf('%s %s', $this->user->first_name, $this->user->last_name),
                'url' => sprintf('%s/auth/reset-password?token=%s', $this->frontendUrl, $this->userToken->token),
            ],
        );
    }
}
