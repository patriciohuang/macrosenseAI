<?php

namespace App\Controllers;

use App\Services\IMealService;
use App\Middleware\AuthMiddleware;
use App\Handlers\ErrorHandler;
use App\Exceptions\DatabaseException;

class MealController
{
    private IMealService $mealService;

    public function __construct(IMealService $mealService)
    {
        $this->mealService = $mealService;
    }

    public function index(): void
    {
        ErrorHandler::handleAuth(function () {
            $user = AuthMiddleware::verify();
            $filters = [
                'date'   => $_GET['date']   ?? null,
                'search' => $_GET['search'] ?? null,
                'limit'  => $_GET['limit']  ?? null,
                'offset' => $_GET['offset'] ?? null,
            ];

            if (!empty($filters['date']) && isset($_GET['totals'])) {
                echo json_encode($this->mealService->getDailyTotals($user['id'], $filters['date']));
                return;
            }

            echo json_encode($this->mealService->getAll($user['id'], $filters));
        });
    }

    public function show(array $vars): void
    {
        ErrorHandler::handleAuth(function () use ($vars) {
            $user = AuthMiddleware::verify();
            $meal = $this->mealService->getById((int) $vars['id'], $user['id']);

            if (!$meal) {
                throw DatabaseException::mealNotFound();
            }

            echo json_encode($meal);
        });
    }

    public function store(): void
    {
        ErrorHandler::handleAuth(function () {
            $user = AuthMiddleware::verify();
            $filepath = $this->handleImageUpload($_FILES['image'] ?? null, $_POST['image_base64'] ?? null);
            $filename = basename($filepath);

            $meal = $this->mealService->analyze($user['id'], $filepath, $filename);

            http_response_code(201);
            echo json_encode($meal);
        });
    }

    public function update(array $vars): void
    {
        ErrorHandler::handleAuth(function () use ($vars) {
            $user = AuthMiddleware::verify();
            $data = json_decode(file_get_contents('php://input'), true);
            $meal = $this->mealService->update((int) $vars['id'], $user['id'], $data);

            if (!$meal) {
                throw DatabaseException::mealNotFound();
            }

            echo json_encode($meal);
        });
    }

    public function destroy(array $vars): void
    {
        ErrorHandler::handleAuth(function () use ($vars) {
            $user = AuthMiddleware::verify();
            $deleted = $this->mealService->delete((int) $vars['id'], $user['id']);

            if (!$deleted) {
                throw DatabaseException::mealNotFound();
            }

            http_response_code(204);
        });
    }

    private function handleImageUpload(?array $file, ?string $base64): string
    {
        $uploadDir = '/app/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        // Standard File Upload
        if ($file && !empty($file['tmp_name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                throw ValidationException::invalidFileType($allowedExtensions);
            }

            $filename = uniqid() . '.' . $ext;
            $target = $uploadDir . $filename;

            if (!move_uploaded_file($file['tmp_name'], $target)) {
                throw new Exception("Could not save uploaded file.");
            }
            return $target;
        }

        // Base64 (Camera)
        if (!empty($base64)) {
            // Extract mime type to validate
            if (!preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
                throw ValidationException::invalidBase64Format();
            }

            $ext = strtolower($type[1]);
            if (!in_array($ext, $allowedExtensions)) {
                throw ValidationException::unsupportedImageType($ext);
            }

            $data = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $base64));
            $filename = uniqid() . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
            $target = $uploadDir . $filename;

            file_put_contents($target, $data);
            return $target;
        }

        throw ValidationException::noImageProvided();
    }
}
