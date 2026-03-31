<?php

namespace App\Exceptions;

use Exception;

class ValidationException extends Exception
{
    protected $code = 400;
    protected $message = 'Validation failed';

    public static function invalidFileType(array $allowedTypes): self
    {
        return new self("Invalid file type. Allowed: " . implode(', ', $allowedTypes));
    }

    public static function invalidBase64Format(): self
    {
        return new self("Invalid base64 format.");
    }

    public static function unsupportedImageType(string $type): self
    {
        return new self("Image type '{$type}' not supported.");
    }

    public static function noImageProvided(): self
    {
        return new self("No image provided.");
    }

    public static function invalidImageSize(): self
    {
        return new self("Image size too large.");
    }
}
