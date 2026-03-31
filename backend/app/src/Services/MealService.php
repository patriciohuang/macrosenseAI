<?php

namespace App\Services;

use App\Models\Meal;
use App\Repositories\IMealRepository;
use App\Exceptions\MealAnalysisException;
use App\Exceptions\DatabaseException;
use Exception;

class MealService implements IMealService
{
    private IMealRepository $mealRepository;
    private const MODEL_NAME = 'llava:13b';
    private const OLLAMA_URL = 'http://host.docker.internal:11434/api/chat';

    public function __construct(IMealRepository $mealRepository)
    {
        $this->mealRepository = $mealRepository;
    }

    public function analyze(int $userId, string $filepath, string $filename): Meal
    {
        $macros = $this->fetchMacrosFromAI($filepath);

        if (!$macros) {
            // Clean up temporary file even if AI analysis fails
            $this->cleanupTemporaryFile($filepath);
            throw MealAnalysisException::aiAnalysisFailed();
        }

        try {
            $meal = $this->mealRepository->create(
                $userId,
                $macros['name'] ?? 'Meal',
                $macros['calories'],
                $macros['carbs'],
                $macros['protein'],
                $macros['fat']
            );
        } catch (Exception $e) {
            $this->cleanupTemporaryFile($filepath);
            throw DatabaseException::creationFailed($e->getMessage());
        }

        $this->cleanupTemporaryFile($filepath);

        return $meal;
    }

    private function fetchMacrosFromAI(string $filepath): ?array
    {
        if (!file_exists($filepath)) {
            throw MealAnalysisException::fileNotFound($filepath);
        }

        $resizedPath = $this->resizeImage($filepath);
        $imageBase64 = base64_encode(file_get_contents($resizedPath));

        $payload = [
            "model"  => self::MODEL_NAME,
            "stream" => false,
            "messages" => [
                [
                    "role" => "user",
                    "content" => "Analyze this food image. Return ONLY a JSON object with keys: 'name' (short meal description), 'calories', 'carbs', 'protein', 'fat'. Do not include any other text or disclaimers.",
                    "images" => [$imageBase64]
                ]
            ]
        ];

        $ch = curl_init(self::OLLAMA_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            throw MealAnalysisException::networkError(curl_error($ch));
        }

        $info = curl_getinfo($ch);
        if ($info['http_code'] !== 200) {
            $errorData = json_decode($response, true);
            throw MealAnalysisException::aiServiceError($info['http_code'], $errorData['error'] ?? null);
        }

        return $this->parseAIContent($response);
    }

    private function parseAIContent(string $rawResponse): ?array
    {
        $data = json_decode($rawResponse, true);
        $content = $data['message']['content'] ?? '';

        // Clean common AI formatting like ```json ... ```
        $cleanContent = str_replace(['```json', '```'], '', $content);
        $json = json_decode(trim($cleanContent), true);

        if ($json && isset($json['calories'])) {
            return [
                'name'     => (string) $json['name'] ?? 'Meal',
                'calories' => (int) $json['calories'],
                'carbs'    => $json['carbs'] ?? 0,
                'protein'  => $json['protein'] ?? 0,
                'fat'      => $json['fat'] ?? 0,
            ];
        }

        return null;
    }

    // Resize image before sending to Ollama to reduce memory usage
    private function resizeImage(string $filepath): string
    {
        $image = imagecreatefromstring(file_get_contents($filepath));
        $width  = imagesx($image);
        $height = imagesy($image);

        // Max 800px wide
        if ($width > 800) {
            $newWidth  = 800;
            $newHeight = (int) ($height * 800 / $width);
            $resized   = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            $tempPath = $filepath . '_resized.jpg';
            imagejpeg($resized, $tempPath, 75);
            imagedestroy($resized);
            imagedestroy($image);
            return $tempPath;
        }

        imagedestroy($image);
        return $filepath;
    }

    private function cleanupTemporaryFile(string $filepath): void
    {
        // Always try to delete the original file
        if (file_exists($filepath)) {
            unlink($filepath);
        }

        // Always try to delete the resized version (if it exists)
        $resizedPath = $filepath . '_resized.jpg';
        if (file_exists($resizedPath)) {
            unlink($resizedPath);
        }
    }

    public function getAll(int $userId, array $filters = []): array
    {
        return $this->mealRepository->findAll($userId, $filters);
    }

    public function getById(int $id, int $userId): ?Meal
    {
        return $this->mealRepository->findById($id, $userId);
    }

    public function update(int $id, int $userId, array $data): ?Meal
    {
        return $this->mealRepository->update($id, $userId, $data['meal_name'] ?? 'Meal',  $data['calories'] ?? 0, $data['carbs'] ?? 0, $data['protein'] ?? 0, $data['fat'] ?? 0);
    }

    public function delete(int $id, int $userId): bool
    {
        return $this->mealRepository->delete($id, $userId);
    }

    public function getDailyTotals(int $userId, string $date): array
    {
        return $this->mealRepository->dailyTotals($userId, $date);
    }
}
