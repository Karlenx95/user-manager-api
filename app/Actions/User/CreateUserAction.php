<?php

namespace App\Actions\User;

use App\Models\User;
use App\Services\UserService;

class CreateUserAction
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function execute(array $data): User
    {
        return $this->userService->createUser($data);
    }
}

