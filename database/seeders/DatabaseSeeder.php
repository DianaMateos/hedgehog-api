<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Hedgehog;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //1.Se crean los roles
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        //2.Se crea el usuario admin
        $admin = User::create([
            'name' => 'Admin Hedgehog',
            'email' => 'admin@hedgehog.com',
            'password' => Hash::make('password123'),
            'role_id' => $adminRole->id,
        ]);

        //3.Se crea un usuario normal
        $user = User::create([
            'name' => 'Diana Mateos',
            'email' => 'diana@hedgehog.com',
            'password' => Hash::make('password123'),
            'role_id' => $userRole->id,
        ]);

        //4.Se crean erizos de prueba
        Hedgehog::create([
            'user_id' => $admin->id,
            'name' => 'Holly',
            'species' => 'Africano Pigmeo',
            'age' => 2,
            'description' => 'Un erizo muy curioso y activo.',
            'image_url' => 'https://images.unsplash.com/photo-1574158622682-e40e69881006',
        ]);

        Hedgehog::create([
            'user_id' => $admin->id,
            'name' => 'Tang',
            'species' => 'Alergino Blanco',
            'age' => 1,
            'description' => 'Le encanta dormir en cobijitas suaves.',
            'image_url' => 'https://images.unsplash.com/photo-1584447128309-b26e1e114842',
        ]);
    }
}