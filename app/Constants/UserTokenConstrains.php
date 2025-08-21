<?php

namespace App\Constants;

use Symfony\Component\HttpKernel\Exception\HttpException;

class UserTokenConstrains
{
    public const TYPE_ACCESS_TOKEN = 'access_token';
    public const TYPE_REFRESH_TOKEN = 'refresh_token';
    public const TYPE_VERIFICATION_TOKEN = 'verification_token';
    public const TYPE_RESET_PASSWORD_TOKEN = 'reset_password_token';
    public const TYPE_MAGIC_LINK_TOKEN = 'magic_link_token';

    public static function getDuration(string $tokenType): int
    {
        return match ($tokenType) {
            self::TYPE_ACCESS_TOKEN => 30 * 24 * 60 * 60,
            self::TYPE_REFRESH_TOKEN => 4 * 30 * 24 * 60 * 60,
            self::TYPE_VERIFICATION_TOKEN,
            self::TYPE_RESET_PASSWORD_TOKEN => 30 * 60,
            self::TYPE_MAGIC_LINK_TOKEN => 15 * 60,
            default => throw new HttpException('500', sprintf('Unexpected token type: %s', $tokenType)),
        };
    }

    public static function getLength(string $tokenType): int
    {
        return match ($tokenType) {
            self::TYPE_ACCESS_TOKEN,
            self::TYPE_REFRESH_TOKEN => 200,
            self::TYPE_VERIFICATION_TOKEN,
            self::TYPE_RESET_PASSWORD_TOKEN,
            self::TYPE_MAGIC_LINK_TOKEN => 50,
            default => throw new HttpException('500', sprintf('Unexpected token type: %s', $tokenType)),
        };
    }
}
