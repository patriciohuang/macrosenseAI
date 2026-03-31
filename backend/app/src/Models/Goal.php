<?php

namespace App\Models;

class Goal
{
    public ?int $id = null;
    public int $user_id;
    public int $calories_goal;
    public int $carbs_goal;
    public int $protein_goal;
    public int $fat_goal;
    public string $created_at;
    public string $updated_at;

    public function __construct(
        int $user_id,
        int $calories_goal = 2000,
        int $carbs_goal = 250,
        int $protein_goal = 50,
        int $fat_goal = 65,
        ?string $created_at = null,
        ?string $updated_at = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->calories_goal = $calories_goal;
        $this->carbs_goal = $carbs_goal;
        $this->protein_goal = $protein_goal;
        $this->fat_goal = $fat_goal;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->updated_at = $updated_at ?? date('Y-m-d H:i:s');
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'calories_goal' => $this->calories_goal,
            'carbs_goal' => $this->carbs_goal,
            'protein_goal' => $this->protein_goal,
            'fat_goal' => $this->fat_goal,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
