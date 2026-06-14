<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@ams-ges.local'],
            [
                'name' => 'Administrador AMS',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'timezone' => 'America/Santiago',
                'is_active' => true,
            ]
        );

        $admin->assignRole('super-admin');

        $this->call(AmsSeeder::class);
    }
}
