<?php

namespace Database\Seeders;

use App\Constants\RoleConstant;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (RoleConstant::LABELS as $code => $name) {
            Role::updateOrCreate(
                ['code' => $code],
                ['name' => $name],
            );
        }
    }
}
