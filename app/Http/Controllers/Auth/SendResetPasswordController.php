<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Mail\MailService;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;

class SendResetPasswordController extends BaseController
{
    public function __invoke(UserRequest $request): JsonResponse
    {
        return $this->sendAuthEmail($request, MailService::RESET_PASSWORD_CALLBACK);
    }
}
