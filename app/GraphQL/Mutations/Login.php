<?php

namespace App\GraphQL\Mutations;

use App\Actions\Auth\LoginAction;

class Login
{
    public function __construct(
        protected LoginAction $loginAction
    ) {}

    public function resolve($rootValue, array $args): array
    {
        $request = request();
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();

        return $this->loginAction->execute(
            $args['email'],
            $args['password'],
            $ipAddress,
            $userAgent
        );
    }
}

