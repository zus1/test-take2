<?php

namespace App\Http\Controllers\Auth;

use App\Constants\UserTokenConstrains;
use App\Repositories\UserTokenRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TokenRefreshController
{
    public function __construct(
        private UserTokenRepository $repository,
    )
    {
    }

    public function __invoke(Request $request)
    {
        $refresh_token = $this->repository->findByString($request->input('refresh_token'));
        $new_refresh_token = $this->repository->issueNewRefreshToken($refresh_token);

        $user = $new_refresh_token->user;

        $new_access_token = $this->repository->create($user, UserTokenConstrains::TYPE_ACCESS_TOKEN);

        return new JsonResponse([
            'access_token' => $new_access_token->token,
            'refresh_token' => $new_refresh_token->token,
        ]);
    }
}
