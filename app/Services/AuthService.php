<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\UserLoginRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected UserLoginRepositoryInterface $userLoginRepository
    ) {}

    public function attemptLogin(string $email, string $password, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            return [
                'success' => false,
                'message' => 'Неверные учетные данные.',
                'user' => null,
                'token' => null,
            ];
        }

        $this->userLoginRepository->create($user->id, $ipAddress, $userAgent);

        $token = base64_encode($user->id . '|' . now()->timestamp . '|' . bin2hex(random_bytes(32)));

        return [
            'success' => true,
            'message' => 'Авторизация успешна.',
            'user' => $user,
            'token' => $token,
        ];
    }

    public function getLoginHistory(int $userId, int $limit = 10): array
    {
        return $this->userLoginRepository->getLoginHistory($userId, $limit);
    }

    public function getLastLogin(int $userId)
    {
        return $this->userLoginRepository->getLastLoginByUserId($userId);
    }
}

