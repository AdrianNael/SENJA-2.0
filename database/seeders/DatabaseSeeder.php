<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            JenisMitraSeeder::class,
            LingkupKerjaSeeder::class,
            NegaraSeeder::class,
            StatusKerjasamaSeeder::class,
            StatusDokumenSeeder::class,
            TipeKerjasamaSeeder::class,
            UserRoleSeeder::class,
            UserStatusSeeder::class,
            MitraSeeder::class,
            FungsiDirektoratSeeder::class,
            EmployeeSeeder::class,
            TipeFormSeeder::class,
            KerjasamaSeeder::class,
        ]);
    }
}
