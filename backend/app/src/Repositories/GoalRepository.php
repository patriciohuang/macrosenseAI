<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\Goal;
use PDO;

class GoalRepository extends Repository implements IGoalRepository
{
    public function findByUserId(int $userId): ?Goal
    {
        $stmt = $this->getConnection()->prepare(
            'SELECT * FROM user_goals WHERE user_id = :user_id'
        );
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            return null;
        }
        
        return new Goal(
            $result['user_id'],
            $result['calories_goal'],
            $result['carbs_goal'],
            $result['protein_goal'],
            $result['fat_goal'],
            $result['created_at'],
            $result['updated_at'],
            $result['id']
        );
    }

    public function create(int $userId, int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): Goal
    {
        $stmt = $this->getConnection()->prepare(
            'INSERT INTO user_goals (user_id, calories_goal, carbs_goal, protein_goal, fat_goal)
             VALUES (:user_id, :calories_goal, :carbs_goal, :protein_goal, :fat_goal)
             ON DUPLICATE KEY UPDATE
             calories_goal = VALUES(calories_goal),
             carbs_goal = VALUES(carbs_goal),
             protein_goal = VALUES(protein_goal),
             fat_goal = VALUES(fat_goal),
             updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':calories_goal' => $caloriesGoal,
            ':carbs_goal' => $carbsGoal,
            ':protein_goal' => $proteinGoal,
            ':fat_goal' => $fatGoal,
        ]);
        return $this->findByUserId($userId);
    }

    public function update(int $userId, int $caloriesGoal, int $carbsGoal, int $proteinGoal, int $fatGoal): ?Goal
    {
        $stmt = $this->getConnection()->prepare(
            'UPDATE user_goals SET calories_goal = :calories_goal, carbs_goal = :carbs_goal,
             protein_goal = :protein_goal, fat_goal = :fat_goal, updated_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id'
        );
        $stmt->execute([
            ':calories_goal' => $caloriesGoal,
            ':carbs_goal' => $carbsGoal,
            ':protein_goal' => $proteinGoal,
            ':fat_goal' => $fatGoal,
            ':user_id' => $userId,
        ]);
        return $this->findByUserId($userId);
    }

    public function delete(int $userId): bool
    {
        $stmt = $this->getConnection()->prepare(
            'DELETE FROM user_goals WHERE user_id = :user_id'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }
}
