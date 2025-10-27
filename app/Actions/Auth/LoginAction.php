<?php

namespace App\Actions\Auth;

use App\Services\AuthService;

class LoginAction
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function execute(string $email, string $password, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        return $this->authService->attemptLogin($email, $password, $ipAddress, $userAgent);
    }
}

