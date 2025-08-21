<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Mail\MailService;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;

abstract class BaseController extends Controller
{
    public function __construct(
        private MailService $mailer,
        private UserRepository $repository,
    ) {
    }

    protected function sendAuthEmail(UserRequest $request, string $mailerCallback): JsonResponse
    {
        $user = $this->repository->findByEmail($request->input('email'));

        try {
            $this->mailer->{$mailerCallback}($user);
        } catch (\Exception) {
            return new JsonResponse([
                'sent' => false,
            ], status: JsonResponse::HTTP_BAD_REQUEST);
        }

        return new JsonResponse([
            'sent' => true,
        ], status: JsonResponse::HTTP_OK);
    }
}
