<?php
namespace App\Repositories;

use App\Models\Meal;

interface IMealRepository
{
    public function findAll(int $userId, array $filters): array;
    public function findById(int $id, int $userId): ?Meal;
    public function create(int $userId, string $mealName, int $calories, int $carbs, int $protein, int $fat): Meal;
    public function update(int $id, int $userId, string $mealName, int $calories, int $carbs, int $protein, int $fat): ?Meal;
    public function delete(int $id, int $userId): bool;
    public function dailyTotals(int $userId, string $date): array;
}