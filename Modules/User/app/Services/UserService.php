<?php

namespace Modules\User\app\Services;

use Modules\User\app\Repositories\UserRepository;
use Modules\User\app\Repositories\UserRepositoryInterface;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function create (array $data)
    {
        return $this->userRepository->create($data);
    }
}
