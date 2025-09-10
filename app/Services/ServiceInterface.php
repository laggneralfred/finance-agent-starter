<?php

namespace App\Services;

interface AccountServiceInterface
{
    public function accountOverview(): array;
    public function positions(): array;
    public function cash(): array;
}
