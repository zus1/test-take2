<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\UserRequest;
use App\Repositories\UserRepository;
use App\Repositories\UserTokenRepository;
use Illuminate\Http\JsonResponse;

class ResetPasswordController
{
    public function __construct(
        private UserRepository $userRepository,
        private UserTokenRepository $userTokenRepository
    ){
    }

    public function __invoke(UserRequest $request): JsonResponse
    {
        $token = $this->userTokenRepository->findByString($request->query('token'));
        $user = $token->user;

        $this->userRepository->updatePassword($user, $request->input());
        $this->userTokenRepository->markAsUsed($token);

        return new JsonResponse([], status:JsonResponse::HTTP_NO_CONTENT);
    }
}
