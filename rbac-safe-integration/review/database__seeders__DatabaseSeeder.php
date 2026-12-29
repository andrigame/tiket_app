<?php

namespace Database\Seeders;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Role dan permission memakai guard web karena aplikasi menggunakan session login Laravel.
        $permissions = [
            'events.view', 'events.create', 'events.update', 'events.delete',
            'tickets.view', 'tickets.create', 'tickets.update', 'tickets.delete',
            'orders.view_any', 'orders.update', 'orders.delete',
            'orders.create', 'orders.view_own', 'payments.pay_own',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customer = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $admin->syncPermissions($permissions);
        $customer->syncPermissions([
            'events.view',
            'orders.create',
            'orders.view_own',
            'payments.pay_own',
        ]);

        // Pertahankan akun demo yang sudah ada, tetapi jangan menjadikannya admin otomatis.
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')],
        );

        // Semua akun lama diberi role customer jika belum memiliki role.
        User::query()->each(function (User $user) use ($customer): void {
            if (! $user->hasAnyRole(['admin', 'customer'])) {
                $user->assignRole($customer);
            }
        });

        // Admin ditetapkan secara eksplisit melalui ADMIN_EMAIL di file .env.
        $adminEmail = env('ADMIN_EMAIL');
        if ($adminEmail) {
            $adminUser = User::where('email', $adminEmail)->first();
            if ($adminUser) {
                $adminUser->syncRoles([$admin]);
            }
        }
    }
}
