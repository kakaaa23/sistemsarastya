<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        // 1. Pastikan SEMUA Role ada
        $roles = ['super_admin', 'admin', 'user'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $superAdminUsername = 'superadmin';

        // 2. Cari atau Buat Super Admin
        $user = User::firstOrCreate(
            ['username' => $superAdminUsername],
            [
                'name' => 'Super Admin',
                'telegram_username' => 'superadmintel',
                'password' => Hash::make('sarastyasuperadmin9b'),
                'role' => 'super_admin',
                'status' => 'approved',
            ]
        );

        // 3. Sync Role untuk Super Admin
        if (!$user->hasRole('super_admin')) {
            $user->assignRole('super_admin');
            $this->command->info("✅ Role 'super_admin' berhasil di-assign ke user '$superAdminUsername'.");
        }

        // 4. FIX: Sync role untuk semua user lain yang mungkin kehilangan role
        $allUsers = User::all();
        foreach ($allUsers as $u) {
            if (!empty($u->role) && in_array($u->role, $roles)) {
                if (!$u->hasRole($u->role)) {
                    $u->assignRole($u->role);
                    $this->command->info("✅ Fixed: Role '{$u->role}' assigned to user '{$u->username}'");
                }
            }
        }
    }
}
