<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\UserRequest;
use App\Mail\MailService;
use App\Repositories\UserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

class RegisterController
{
    public function __construct(
        private UserRepository $repository,
        private MailService $mailer,
    )
    {
    }

    public function __invoke(UserRequest $request): JsonResponse
    {
        $data = $request->input();

        $user = $this->repository->create($data);

        try {
            $this->mailer->sendVerificationEmail($user);
        } catch (\Exception $e) {
            #if email fails, don't brake the main flow
            dd($e->getMessage());
        }

        return new JsonResponse($user->toArray(), JsonResponse::HTTP_CREATED);
    }
}
