<?php

namespace App\GraphQL\Mutations;

use App\Actions\User\CreateUserAction;
use App\Actions\User\UpdateUserAction;
use App\Models\User;

class UpsertUser
{
    public function __construct(
        protected CreateUserAction $createUserAction,
        protected UpdateUserAction $updateUserAction
    ) {}

    public function resolve($rootValue, array $args): User
    {
        $id = $args['id'] ?? null;
        
        $data = [
            'name' => $args['name'],
            'email' => $args['email'],
        ];

        if (isset($args['password'])) {
            $data['password'] = $args['password'];
        }
        
        if ($id) {
            return $this->updateUserAction->execute($id, $data);
        }
        
        return $this->createUserAction->execute($data);
    }
}

