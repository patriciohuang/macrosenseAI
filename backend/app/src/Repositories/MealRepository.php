<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\Meal;
use PDO;

class MealRepository extends Repository implements IMealRepository
{
    public function findAll(int $userId, array $filters = []): array
    {
        $where  = ['user_id = :user_id'];
        $params = [':user_id' => $userId];

        if (!empty($filters['date'])) {
            $where[]         = 'DATE(eaten_at) = :date';
            $params[':date'] = $filters['date'];
        }
        if (!empty($filters['search'])) {
            $where[] = 'meal_name LIKE :search';
            // The % signs allow partial matching
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $limit  = isset($filters['limit'])  ? (int) $filters['limit']  : 20;
        $offset = isset($filters['offset']) ? (int) $filters['offset'] : 0;

        $sql  = 'SELECT * FROM meals WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY eaten_at DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->getConnection()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, Meal::class);
        return $stmt->fetchAll();
    }

    public function findById(int $id, int $userId): ?Meal
    {
        $stmt = $this->getConnection()->prepare(
            'SELECT * FROM meals WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, Meal::class);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $userId, string $mealName, int $calories, int $carbs, int $protein, int $fat): Meal
    {
        $stmt = $this->getConnection()->prepare(
            'INSERT INTO meals (user_id, meal_name, calories, carbs, protein, fat)
             VALUES (:user_id, :meal_name, :calories, :carbs, :protein, :fat)'
        );
        $stmt->execute([
            ':user_id'    => $userId,
            ':meal_name'  => $mealName,
            ':calories'   => $calories,
            ':carbs'      => $carbs,
            ':protein'    => $protein,
            ':fat'        => $fat,
        ]);
        return $this->findById((int) $this->getConnection()->lastInsertId(), $userId);
    }

    public function update(int $id, int $userId, string $name, int $calories, int $carbs, int $protein, int $fat): ?Meal
    {
        $stmt = $this->getConnection()->prepare(
            'UPDATE meals SET meal_name = :meal_name, calories = :calories, carbs = :carbs,
             protein = :protein, fat = :fat
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            ':meal_name' => $name,
            ':calories' => $calories,
            ':carbs'    => $carbs,
            ':protein'  => $protein,
            ':fat'      => $fat,
            ':id'       => $id,
            ':user_id'  => $userId,
        ]);
        return $this->findById($id, $userId);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->getConnection()->prepare(
            'DELETE FROM meals WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function dailyTotals(int $userId, string $date): array
    {
        $stmt = $this->getConnection()->prepare(
            'SELECT SUM(calories) as calories, SUM(carbs) as carbs,
                    SUM(protein) as protein, SUM(fat) as fat
             FROM meals WHERE user_id = :user_id AND DATE(eaten_at) = :date'
        );
        $stmt->execute([':user_id' => $userId, ':date' => $date]);
        return $stmt->fetch();
    }
}
