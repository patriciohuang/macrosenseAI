<?php

namespace App\Repositories;

use App\Models\Goal;

interface IGoalRepository
{
    public function findByUserId(int $userId): ?Goal;
    public function create(int $userId, int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): Goal;
    public function update(int $userId, int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): ?Goal;
    public function delete(int $userId): bool;
}
