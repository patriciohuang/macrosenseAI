<?php

namespace App\Controllers;

use App\Services\IMealService;
use App\Middleware\AuthMiddleware;

class MealController
{
    private IMealService $mealService;

    public function __construct(IMealService $mealService)
    {
        $this->mealService = $mealService;
    }

    public function index(): void
    {
        $user    = AuthMiddleware::verify();
        $filters = [
            'date'   => $_GET['date']   ?? null,
            'search' => $_GET['search'] ?? null,
            'limit'  => $_GET['limit']  ?? 20,
            'offset' => $_GET['offset'] ?? 0,
        ];

        if (!empty($filters['date']) && isset($_GET['totals'])) {
            echo json_encode($this->mealService->getDailyTotals($user['id'], $filters['date']));
            return;
        }

        echo json_encode($this->mealService->getAll($user['id'], $filters));
    }

    public function show(array $vars): void
    {
        $user = AuthMiddleware::verify();
        $meal = $this->mealService->getById((int) $vars['id'], $user['id']);

        if (!$meal) {
            http_response_code(404);
            echo json_encode(['error' => 'Meal not found']);
            return;
        }

        echo json_encode($meal);
    }

    public function store(): void
    {
        $user = AuthMiddleware::verify();

        try {
            // 1. Validate and get the path to the image
            $filepath = $this->handleImageUpload($_FILES['image'] ?? null, $_POST['image_base64'] ?? null);
            $filename = basename($filepath);

            // 2. Business Logic
            $meal = $this->mealService->analyze($user['id'], $filepath, $filename);

            http_response_code(201);
            echo json_encode($meal);
        } catch (\InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Internal Server Error: ' . $e->getMessage()]);
        }
    }

    public function update(array $vars): void
    {
        $user = AuthMiddleware::verify();
        $data = json_decode(file_get_contents('php://input'), true);
        $meal = $this->mealService->update((int) $vars['id'], $user['id'], $data);

        if (!$meal) {
            http_response_code(404);
            echo json_encode(['error' => 'Meal not found']);
            return;
        }

        echo json_encode($meal);
    }

    public function destroy(array $vars): void
    {
        $user    = AuthMiddleware::verify();
        $deleted = $this->mealService->delete((int) $vars['id'], $user['id']);

        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['error' => 'Meal not found']);
            return;
        }

        http_response_code(204);
    }

    /**
     * Handles validation and movement of files.
     * Throws InvalidArgumentException for user errors (400)
     * Throws Exception for system errors (500)
     */
    private function handleImageUpload(?array $file, ?string $base64): string
    {
        $uploadDir = '/app/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        // Scenario A: Standard File Upload
        if ($file && !empty($file['tmp_name'])) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                throw new \InvalidArgumentException("Invalid file type. Allowed: " . implode(', ', $allowedExtensions));
            }

            $filename = uniqid() . '.' . $ext;
            $target = $uploadDir . $filename;

            if (!move_uploaded_file($file['tmp_name'], $target)) {
                throw new \Exception("Could not save uploaded file.");
            }
            return $target;
        }

        // Scenario B: Base64 (Camera)
        if (!empty($base64)) {
            // Extract mime type to validate
            if (!preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
                throw new \InvalidArgumentException("Invalid base64 format.");
            }

            $ext = strtolower($type[1]); // e.g., 'jpeg', 'png'
            if (!in_array($ext, $allowedExtensions)) {
                throw new \InvalidArgumentException("Base64 image type '$ext' not supported.");
            }

            $data = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $base64));
            $filename = uniqid() . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
            $target = $uploadDir . $filename;

            file_put_contents($target, $data);
            return $target;
        }

        throw new \InvalidArgumentException("No image provided.");
    }
}
