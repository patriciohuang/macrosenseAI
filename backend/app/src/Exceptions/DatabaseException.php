<?php

namespace App\Exceptions;

use Exception;

class DatabaseException extends Exception
{
    protected $code = 500;
    protected $message = 'Database operation failed';

    public static function mealNotFound(): self
    {
        return new self("Meal not found", 404);
    }

    public static function creationFailed(string $details = null): self
    {
        $message = $details ?? "Failed to create meal record";
        return new self($message);
    }

    public static function updateFailed(string $details = null): self
    {
        $message = $details ?? "Failed to update meal record";
        return new self($message);
    }

    public static function deletionFailed(string $details = null): self
    {
        $message = $details ?? "Failed to delete meal record";
        return new self($message);
    }

    public static function goalNotFound(): self
    {
        return new self("Goal not found", 404);
    }

    public static function invalidGoalValues(): self
    {
        return new self("Goal values must be positive numbers", 400);
    }

    public static function goalValuesTooHigh(): self
    {
        return new self("Goal values are too high", 400);
    }
}
