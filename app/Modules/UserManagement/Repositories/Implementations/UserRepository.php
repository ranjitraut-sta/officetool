<?php

namespace App\Modules\UserManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\UserManagement\Models\User;
use App\Modules\UserManagement\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected $model;

    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function getUsers()
    {
        $users = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.id', 'users.name', 'users.last_login', 'users.email', 'users.status', 'roles.name as role_name')
            ->get();

        return $users;
    }

    public function keepLastLogin($userId)
    {
        DB::table('users')->where('id', $userId)->update(['last_login' => now()]);
    }

    public function getAllActiveUsers()
    {
        return $this->model::where('status', 1)->select('id', 'name', 'full_name')->get();
    }

    public function getBaseQuery()
    {
        return $this->model
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as role_name');
    }

    public function checkUserEnrollment($userId)
    {
        return DB::table('course_enrollments')->where('user_id', $userId)->exists();
    }

    public function getTotalUserInSystem()
    {
        return DB::table('users')->count();
    }

    public function isUserLoggedIn($name)
    {
        return $this->model->where('name', $name)->where('is_logged_in', 1)->exists();
    }

    public function findByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function handleUserStstatus($id, $status)
    {
        return $this->model->where('id', $id)->update(['status' => $status]);
    }

}
