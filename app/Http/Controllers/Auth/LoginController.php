<?php

namespace App\Http\Controllers\Auth;

use App\Dto\LoginResponseDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Repositories\UserTokenRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

class LoginController extends Controller
{
    public function __construct(
        private UserTokenRepository $tokenRepository
    ){
    }

    public function __invoke(UserRequest $request)
    {
        if(Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password'), 'is_email_verified' => 1])) {
            $user = Auth::user();

            return new JsonResponse(LoginResponseDto::create(user: $user, userTokenRepository: $this->tokenRepository));
        }

        throw new HttpException(401, 'Unauthorized');
    }
}
