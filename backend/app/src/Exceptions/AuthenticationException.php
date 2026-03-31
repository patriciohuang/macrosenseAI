<?php

namespace App\Exceptions;

use Exception;

class AuthenticationException extends Exception
{
    protected $code = 401;
    protected $message = 'Authentication failed';

    public static function unauthorized(): self
    {
        return new self("Unauthorized access");
    }

    public static function invalidToken(): self
    {
        return new self("Invalid or expired token");
    }

    public static function userNotFound(): self
    {
        return new self("User not found");
    }
}
