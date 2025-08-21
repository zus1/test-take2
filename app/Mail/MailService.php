<?php

namespace App\Mail;

use App\Constants\UserTokenConstrains;
use App\Models\User;
use App\Repositories\UserTokenRepository;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public const VERIFICATION_CALLBACK = 'sendVerificationEmail';
    public const RESET_PASSWORD_CALLBACK = 'sendResetPasswordEmail';
    public const MAGIC_LINK_CALLBACK = 'sendMagicLink';

    public function __construct(
        private UserTokenRepository $repository,
    ){
    }

    public function sendVerificationEmail(User $user): void
    {
        $token = $this->repository->create($user, type: UserTokenConstrains::TYPE_VERIFICATION_TOKEN);

        Mail::to($user)->send(new Verification($user, $token));
    }

    public function sendResetPasswordEmail(User $user): void
    {
        $token = $this->repository->create($user, type: UserTokenConstrains::TYPE_RESET_PASSWORD_TOKEN);

        Mail::to($user)->send(new ResetPassword($user, $token));
    }

    public function sendMagicLink(User $user): void
    {
        $token = $this->repository->create($user, type: UserTokenConstrains::TYPE_MAGIC_LINK_TOKEN);

        Mail::to($user)->send(new MagicLink($user, $token));
    }
}
