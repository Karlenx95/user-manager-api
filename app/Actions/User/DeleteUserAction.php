<?php

namespace App\Actions\User;

use App\Services\UserService;

class DeleteUserAction
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function execute(int $id): bool
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            throw new \Exception("Пользователь с ID {$id} не найден.");
        }

        return $this->userService->deleteUser($id);
    }
}