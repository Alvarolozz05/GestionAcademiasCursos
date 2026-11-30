<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Student::create([
            'name' => 'Álvaro',
            'surname' => 'López',
            'email' => 'alvaro@example.com',
            'phone' => '600123456',
            'date_of_birth' => '2005-08-02',
        ]);

        Student::create([
            'name' => 'María',
            'surname' => 'García',
            'email' => 'maria@example.com',
            'phone' => '600234567',
            'date_of_birth' => '2004-05-15',
        ]);

        Student::create([
            'name' => 'Carlos',
            'surname' => 'Martínez',
            'email' => 'carlos@example.com',
            'phone' => '600345678',
            'date_of_birth' => '2003-11-20',
        ]);
    }
}