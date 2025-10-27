<?php

namespace App\Providers;

use App\Repositories\Contracts\UserLoginRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\UserLoginRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserLoginRepositoryInterface::class, UserLoginRepository::class);
    }

    public function boot(): void
    {
    }
}

