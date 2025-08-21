<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\UserRequest;
use App\Mail\MailService;

class SendMagicLinkController extends BaseController
{
    public function __invoke(UserRequest $request)
    {
        return $this->sendAuthEmail($request, MailService::MAGIC_LINK_CALLBACK);
    }
}
