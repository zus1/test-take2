<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ResetPassword extends BaseMailable
{
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->fromAddress,
            subject: 'Reset password',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'email.auth.reset-password-text',
            markdown: 'email.auth.reset-password',
            with: [
                'name' => sprintf('%s %s', $this->user->first_name, $this->user->last_name),
                'url' => sprintf('%s/auth/reset-password?token=%s', $this->frontendUrl, $this->userToken->token),
            ],
        );
    }
}
