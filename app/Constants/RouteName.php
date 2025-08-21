<?php

namespace App\Constants;

class RouteName
{
    public const AUTH_REGISTER = 'auth.register';
    public const AUTH_LOGIN = 'auth.login';
    public const AUTH_VERIFY = 'auth.verify';
    public const AUTH_VERIFY_RESEND = 'auth.verify.resend';
    public const AUTH_MAGIC_LINK_SEND = 'auth.magic.link.send';
    public const AUTH_MAGIC_LINK = 'auth.magic_link';
    public const AUTH_RESET_PASSWORD_SEND = 'auth.reset_password.send';
    public const AUTH_RESET_PASSWORD = 'auth.reset_password';
    public const AUTH_TOKEN_REFRESH = 'auth.token.refresh';
}
