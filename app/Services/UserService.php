<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function getPaginatedUsers(int $perPage, string $orderBy = 'id', string $sortOrder = 'asc'): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage, $orderBy, $sortOrder);
    }

    public function getAllUsers()
    {
        return $this->userRepository->all();
    }

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function createUser(array $data): User
    {
        $this->validateUserData($data);

        if ($this->userRepository->existsByEmail($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['Email уже используется.']
            ]);
        }

        return $this->userRepository->create($data);
    }

    public function updateUser(int $id, array $data): User
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \Exception("Пользователь с ID {$id} не найден.");
        }

        $this->validateUserData($data, $id);

        if (isset($data['email']) && $this->userRepository->existsByEmail($data['email'], $id)) {
            throw ValidationException::withMessages([
                'email' => ['Email уже используется.']
            ]);
        }

        return $this->userRepository->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }

    protected function validateUserData(array $data, ?int $userId = null): void
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ];

        if (!$userId) {
            $rules['password'] = 'required|string|min:8';
        } else {
            $rules['password'] = 'nullable|string|min:8';
        }

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}

