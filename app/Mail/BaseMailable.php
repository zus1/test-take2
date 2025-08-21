<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Mail\Mailable;

abstract class BaseMailable extends Mailable
{
    protected string $frontendUrl;
    protected string $fromAddress;
    protected string $fromName;

    public function __construct(
        protected User $user,
        protected UserToken $userToken,
    ){
        $this->frontendUrl = config('app.frontend_url');
        $this->fromAddress = config('mail.from.address');
        $this->fromName = config('mail.from.name');
    }
}
