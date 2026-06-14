<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'superadmin@gateway.com'],
            [
                'name'           => 'Super Admin',
                'email'          => 'superadmin@gateway.com',
                'password'       => Hash::make('superadmin123'),
                'role'           => 'admin',
                'tenant_id'      => null,
                'is_super_admin' => true,
            ]
        );

        $this->command->info('Super admin created: superadmin@gateway.com / superadmin123');
    }
}
