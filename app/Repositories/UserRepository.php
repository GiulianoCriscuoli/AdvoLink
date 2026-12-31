<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends RepositoryBase
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmailWithTrashed(string $email): ?User
    {
        return $this->model->withTrashed()->where('email', $email)->first();
    }

    public function findTrashedByEmail(string $email): ?User
    {
        return $this->model->onlyTrashed()->where('email', $email)->first();
    }
}
