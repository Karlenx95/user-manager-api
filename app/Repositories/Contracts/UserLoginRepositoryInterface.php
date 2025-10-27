<?php

namespace App\Repositories\Contracts;

use App\Models\UserLogin;

interface UserLoginRepositoryInterface
{
    public function create(int $userId, ?string $ipAddress = null, ?string $userAgent = null): UserLogin;

    public function getLastLoginByUserId(int $userId): ?UserLogin;

    public function getLoginHistory(int $userId, int $limit = 10): array;
}

