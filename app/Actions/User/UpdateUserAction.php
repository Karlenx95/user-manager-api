<?php

namespace App\Actions\User;

use App\Models\User;
use App\Services\UserService;

class UpdateUserAction
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function execute(int $id, array $data): User
    {
        return $this->userService->updateUser($id, $data);
    }
}

