<?php

namespace App\GraphQL\Queries;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Database\Eloquent\Builder;

class UsersQuery
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function resolve($rootValue, array $args): Builder
    {
        $query = User::query();
        
        $query->addSelect([
            'last_login_at' => \App\Models\UserLogin::select('logged_in_at')
                ->whereColumn('user_id', 'users.id')
                ->latest('logged_in_at')
                ->limit(1)
        ]);
        
        $orderBy = $args['orderBy'] ?? 'id';
        $sortOrder = $args['sortOrder'] ?? 'ASC';
        
        $query->orderBy($orderBy, $sortOrder);
        
        return $query;
    }
}

