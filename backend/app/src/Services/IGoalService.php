<?php

namespace App\Services;

use App\Models\Goal;

interface IGoalService
{
    public function getByUserId(int $userId): ?Goal;
    public function createOrUpdate(int $userId, int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): Goal;
    public function delete(int $userId): bool;
}
