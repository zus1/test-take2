<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\UserRequest;
use App\Mail\MailService;
use Illuminate\Http\JsonResponse;

class ReSendVerificationEmailController extends BaseController
{
    public function __invoke(UserRequest $request): JsonResponse
    {
        return $this->sendAuthEmail($request, MailService::VERIFICATION_CALLBACK);
    }
}
