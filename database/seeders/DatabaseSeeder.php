<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Schema::hasTable('roles')) {
            DB::table('roles')->updateOrInsert(
                ['id' => 1],
                ['name' => 'admin', 'created_at' => now(), 'updated_at' => now()]
            );

            DB::table('roles')->updateOrInsert(
                ['id' => 2],
                ['name' => 'user', 'created_at' => now(), 'updated_at' => now()]
            );
        }

        $roleField = 'role_id';
        $adminVal = 1;
        $userVal = 2;

        if (Schema::hasColumn('users', 'role_id')) {
            $roleField = 'role_id';
            $adminVal = 1;
            $userVal = 2;
        } elseif (Schema::hasColumn('users', 'role')) {
            $roleField = 'role';
            $adminVal = 'admin';
            $userVal = 'user';
        } elseif (Schema::hasColumn('users', 'rol')) {
            $roleField = 'rol';
            $adminVal = 'admin';
            $userVal = 'user';
        }

        User::updateOrCreate(
            ['email' => 'admin@hedgehoghub.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                $roleField => $adminVal,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@hedgehoghub.com'],
            [
                'name' => 'Veterinario User',
                'password' => Hash::make('password'),
                $roleField => $userVal,
            ]
        );

        $this->call([
            SpeciesSeeder::class,
        ]);
    }
}