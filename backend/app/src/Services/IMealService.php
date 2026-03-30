<?php
namespace App\Services;

use App\Models\Meal;

interface IMealService
{
    public function getAll(int $userId, array $filters): array;
    public function getById(int $id, int $userId): ?Meal;
    public function update(int $id, int $userId, array $data): ?Meal;
    public function delete(int $id, int $userId): bool;
    public function getDailyTotals(int $userId, string $date): array;
    public function analyze(int $userId, string $filepath, string $filename): Meal;
}