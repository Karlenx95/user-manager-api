<?php

namespace App\GraphQL\Mutations;

use App\Actions\User\DeleteUserAction;

class DeleteUser
{
    public function __construct(
        protected DeleteUserAction $deleteUserAction
    ) {}

    public function resolve($rootValue, array $args): array
    {
        try {
            $success = $this->deleteUserAction->execute($args['id']);

            return [
                'success' => $success,
                'message' => $success ? 'Пользователь успешно удален.' : 'Не удалось удалить пользователя.',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}

