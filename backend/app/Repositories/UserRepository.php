<?php

namespace App\Repositories;
use App\Models\User;
use Illuminate\Support\Collection;
class UserRepository implements UserRepositoryInterface
{
    public function usersCount(): int
    {
        return User::count();
    }
}
