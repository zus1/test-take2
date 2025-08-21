<?php

namespace App\Http\Controllers\Auth;

use App\Dto\LoginResponseDto;
use App\Http\Controllers\Controller;
use App\Repositories\UserTokenRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MagicLinkLoginController extends Controller
{
    public function __construct(
        private UserTokenRepository $userTokenRepository
    )
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $token = $this->userTokenRepository->findByString($request->query('token'));
        } catch (HttpException $e) {
            throw new HttpException(401, $e->getMessage());
        }

        $user = $token->user;

        $responseDto = LoginResponseDto::create($user, $this->userTokenRepository);
        $this->userTokenRepository->markAsUsed($token);

        return new JsonResponse($responseDto);
    }
}
