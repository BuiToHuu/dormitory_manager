<?php

namespace Modules\User\app\Repositories;




use Modules\User\app\Models\UserModel;

class UserRepository implements UserRepositoryInterface
{
    public function create(array $data)
    {
        return UserModel::create($data);
    }
}
