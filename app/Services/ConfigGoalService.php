<?php

namespace App\Services;

class ConfigGoalService implements GoalServiceInterface
{
    public function getGoals(): array
    {
        return [
            'monthly_income_target' => 1500,
            'monthly_income_upper'  => 1600,
        ];
    }
}
