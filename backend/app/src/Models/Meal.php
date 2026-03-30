<?php
namespace App\Models;

class Meal
{
    public int    $id;
    public int    $user_id;
    public ?string $meal_name;
    public int    $calories;
    public int    $carbs;
    public int    $protein;
    public int    $fat;
    public string $eaten_at;
}