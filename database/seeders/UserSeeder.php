<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Infrastructure\Persistence\Eloquent\Model\UserModel;

/**
 * Seeder para datos de ejemplo de usuarios
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => '550e8400-e29b-41d4-a716-446655440001',
                'name' => 'Juan Pérez',
                'email' => 'juan.perez@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '550e8400-e29b-41d4-a716-446655440002',
                'name' => 'María García',
                'email' => 'maria.garcia@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => '550e8400-e29b-41d4-a716-446655440003',
                'name' => 'Carlos López',
                'email' => 'carlos.lopez@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
}
