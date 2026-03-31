<?php

namespace App\Exceptions;

use Exception;

class MealAnalysisException extends Exception
{
    protected $code = 500;
    protected $message = 'Meal analysis failed';

    public static function aiAnalysisFailed(string $details = null): self
    {
        $message = $details ?? 'AI analysis failed to produce valid macro data';
        return new self($message);
    }

    public static function fileNotFound(string $filepath): self
    {
        return new self("Image file not found at: {$filepath}");
    }

    public static function networkError(string $details): self
    {
        return new self("Network error during AI analysis: {$details}");
    }

    public static function aiServiceError(int $httpCode, string $error = null): self
    {
        $message = $error ?? "AI service returned HTTP {$httpCode}";
        return new self($message, $httpCode);
    }
}
