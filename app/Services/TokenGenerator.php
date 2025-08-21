<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class TokenGenerator
{
    public function generateToken(int $length): string
    {
        $characters = '1234567890abcdefghkqwyoplzABCDEFGHJILOPQWY';

        $token_string = '';
        for($i = 0; $i < $length; $i++) {
            $token_string .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $token_string;
    }

    public function generateCode(int $length): int
    {
        $start = '1' . str_repeat('0', $length - 1);
        $end = str_repeat('9', $length);

        return random_int((int)$start, (int)$end);
    }

    public function generateJWT(int $length): string
    {
        #TODO
        #user php openssl library
    }
}
