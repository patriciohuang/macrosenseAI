<?php

namespace App\Handlers;

use App\Exceptions\ValidationException;
use App\Exceptions\MealAnalysisException;
use App\Exceptions\DatabaseException;
use App\Exceptions\AuthenticationException;
use Exception;

class ErrorHandler
{
    /**
     * Handle exceptions and send appropriate JSON response
     */
    public static function handle(Exception $e): void
    {
        $statusCode = 500;
        $message = 'Internal server error';

        switch (true) {
            case $e instanceof ValidationException:
                $statusCode = $e->getCode();
                $message = $e->getMessage();
                break;

            case $e instanceof MealAnalysisException:
                $statusCode = $e->getCode();
                $message = $e->getMessage();
                break;

            case $e instanceof DatabaseException:
                $statusCode = $e->getCode();
                $message = $e->getMessage();
                break;

            case $e instanceof AuthenticationException:
                $statusCode = $e->getCode();
                $message = $e->getMessage();
                break;

            default:
                // Log unexpected errors for debugging
                error_log("Unexpected error: " . $e->getMessage());
                $message = 'Internal server error';
                break;
        }

        http_response_code($statusCode);
        echo json_encode(['error' => $message]);
    }

    /**
     * Handle authentication specifically for routes that need it
     */
    public static function handleAuth(callable $callback): void
    {
        try {
            $callback();
        } catch (Exception $e) {
            self::handle($e);
        }
    }

    /**
     * Handle public routes (no authentication required)
     */
    public static function handlePublic(callable $callback): void
    {
        try {
            $callback();
        } catch (Exception $e) {
            self::handle($e);
        }
    }
}
