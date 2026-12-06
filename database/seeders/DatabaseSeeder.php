<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Classes;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear usuarios
        $users = User::factory(10)->create();

        // 2. Crear clases
        $classes = Classes::factory(5)->create();

        // 3. Insertar directamente en la tabla class_user
        foreach ($users as $user) {
            $randomClasses = $classes->random(rand(1, 2));

            foreach ($randomClasses as $class) {
                DB::table('class_user')->insert([
                    'user_id'          => $user->id,
                    'class_id'         => $class->id,
                    'day_input'        => now(),
                    'day_output'       => now()->addHours(2),
                    'reservation_date' => now()->addDays(rand(1, 5)),
                    'status'           => 'confirmed',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            }
        }
    }
}