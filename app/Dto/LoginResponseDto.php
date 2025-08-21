<?php

namespace App\Dto;

use App\Constants\UserTokenConstrains;
use App\Models\User;
use App\Repositories\UserTokenRepository;
use JsonSerializable;

class LoginResponseDto implements JsonSerializable
{
    private string $access_token;
    private string $refresh_token;
    private User $user;

    private function __construct() {}

    public static function create(User $user, UserTokenRepository $userTokenRepository): self
    {
        $self = new self();
        $self->user = $user;
        $self->access_token = $userTokenRepository->create($user, UserTokenConstrains::TYPE_ACCESS_TOKEN)->token;
        $self->refresh_token = $userTokenRepository->create($user, UserTokenConstrains::TYPE_REFRESH_TOKEN)->token;

        return $self;
    }

    public function jsonSerialize(): array
    {
        return [
            'access_token' => $this->access_token,
            'refresh_token' => $this->refresh_token,
            'user' => $this->user->toArray(),
        ];
    }
}
