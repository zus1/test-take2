<?php

namespace App\Http\Controllers\Auth;

use App\Repositories\UserRepository;
use App\Repositories\UserTokenRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerifyEmailController
{
    public function __construct(
        private UserRepository $userRepository,
        private UserTokenRepository $userTokenRepository
    )
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $token = $this->userTokenRepository->findByString($request->query('token'));
        $user = $token->user;

        $this->userRepository->verify($user);
        $this->userTokenRepository->markAsUsed($token);

        return new JsonResponse([], JsonResponse::HTTP_NO_CONTENT);
    }
}
