<?php

namespace Database\Seeders;

use App\Constants\RoleConstant;
use App\Constants\UserStatusConstant;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PrincipalSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('code', RoleConstant::PRINCIPAL)->firstOrFail();

        User::updateOrCreate(
            ['email' => 'principal@school.test'],
            [
                'role_id' => $role->id,
                'name' => 'Hiệu trưởng',
                'password' => Hash::make('password'),
                'status' => UserStatusConstant::ACTIVE,
            ],
        );
    }
}
