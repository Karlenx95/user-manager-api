<?php

namespace App\Repositories;

use App\Models\UserLogin;
use App\Repositories\Contracts\UserLoginRepositoryInterface;

class UserLoginRepository implements UserLoginRepositoryInterface
{
    public function __construct(
        protected UserLogin $model
    ) {}

    public function create(int $userId, ?string $ipAddress = null, ?string $userAgent = null): UserLogin
    {
        return $this->model->create([
            'user_id' => $userId,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'logged_in_at' => now(),
        ]);
    }

    public function getLastLoginByUserId(int $userId): ?UserLogin
    {
        return $this->model
            ->where('user_id', $userId)
            ->latest('logged_in_at')
            ->first();
    }

    public function getLoginHistory(int $userId, int $limit = 10): array
    {
        return $this->model
            ->where('user_id', $userId)
            ->latest('logged_in_at')
            ->limit($limit)
            ->get()
            ->toArray();
    }
}

