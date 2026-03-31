<?php

namespace App\Services;

use App\Models\Goal;
use App\Repositories\IGoalRepository;
use App\Exceptions\DatabaseException;

class GoalService implements IGoalService
{
    private IGoalRepository $goalRepository;

    public function __construct(IGoalRepository $goalRepository)
    {
        $this->goalRepository = $goalRepository;
    }

    public function getByUserId(int $userId): ?Goal
    {
        return $this->goalRepository->findByUserId($userId);
    }

    public function createOrUpdate(int $userId, int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): Goal
    {
        $this->validateGoals($caloriesGoal, $carbsGoal, $proteinGoal, $fatGoal);
        
        $existingGoal = $this->goalRepository->findByUserId($userId);
        
        if ($existingGoal) {
            return $this->goalRepository->update($userId, $caloriesGoal, $carbsGoal, $proteinGoal, $fatGoal);
        } else {
            return $this->goalRepository->create($userId, $caloriesGoal, $carbsGoal, $proteinGoal, $fatGoal);
        }
    }

    public function delete(int $userId): bool
    {
        return $this->goalRepository->delete($userId);
    }

    private function validateGoals(int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): void
    {
        if ($caloriesGoal < 0 || $carbsGoal < 0 || $proteinGoal < 0 || $fatGoal < 0) {
            throw DatabaseException::invalidGoalValues();
        }
        
        if ($caloriesGoal > 10000 || $carbsGoal > 1000 || $proteinGoal > 500 || $fatGoal > 500) {
            throw DatabaseException::goalValuesTooHigh();
        }
    }
}
