<?php

namespace App\Controllers;

use App\Services\IGoalService;
use App\Middleware\AuthMiddleware;
use App\Handlers\ErrorHandler;
use App\Exceptions\DatabaseException;

class GoalController
{
    private IGoalService $goalService;

    public function __construct(IGoalService $goalService)
    {
        $this->goalService = $goalService;
    }

    public function index(): void
    {
        ErrorHandler::handleAuth(function () {
            $user = AuthMiddleware::verify();
            $goal = $this->goalService->getByUserId($user['id']);
            if (!$goal) {
                // Return default goals if none exist
                echo json_encode([
                    'calories_goal' => 2000,
                    'carbs_goal' => 250,
                    'protein_goal' => 50,
                    'fat_goal' => 65
                ]);
                return;
            }
            
            echo json_encode($goal->toArray());
        });
    }

    public function store(): void
    {
        ErrorHandler::handleAuth(function () {
            $user = AuthMiddleware::verify();
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['calories_goal']) || !isset($data['carbs_goal']) || 
                !isset($data['protein_goal']) || !isset($data['fat_goal'])) {
                throw new \InvalidArgumentException("Missing required goal fields");
            }
            
            $goal = $this->goalService->createOrUpdate(
                $user['id'],
                (int) $data['calories_goal'],
                (int) $data['carbs_goal'],
                (int) $data['protein_goal'],
                (int) $data['fat_goal']
            );
            
            http_response_code(201);
            echo json_encode($goal->toArray());
        });
    }

    public function update(): void
    {
        ErrorHandler::handleAuth(function () {
            $user = AuthMiddleware::verify();
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['calories_goal']) || !isset($data['carbs_goal']) || 
                !isset($data['protein_goal']) || !isset($data['fat_goal'])) {
                throw new \InvalidArgumentException("Missing required goal fields");
            }
            
            $goal = $this->goalService->createOrUpdate(
                $user['id'],
                (int) $data['calories_goal'],
                (int) $data['carbs_goal'],
                (int) $data['protein_goal'],
                (int) $data['fat_goal']
            );
            
            echo json_encode($goal->toArray());
        });
    }

    public function destroy(): void
    {
        ErrorHandler::handleAuth(function () {
            $user = AuthMiddleware::verify();
            $deleted = $this->goalService->delete($user['id']);
            
            if (!$deleted) {
                throw DatabaseException::goalNotFound();
            }
            
            http_response_code(204);
        });
    }
}
