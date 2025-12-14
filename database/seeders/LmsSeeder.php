<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LmsSeeder extends Seeder
{
    public function run(): void
    {
        $teacher1 = User::create([
            'name' => 'Nagy Brandy',
            'email' => 'nagy.brandy@edu.com',
            'password' => Hash::make('brandy123'),
            'role' => 'teacher',
        ]);

        $teacher2 = User::create([
            'name' => 'Anitta Max',
            'email' => 'anitta.max@edu.com',
            'password' => Hash::make('anitta123'),
            'role' => 'teacher',
        ]);

        Subject::create([
          'name' => 'Web Development',
          'description' => 'Learn modern web development techniques',
          'code' => 'IK-WEB001',
          'credit_value' => 6,
          'teacher_id' => $teacher1->id,
      ]);

      Subject::create([
          'name' => 'Database Systems',
          'description' => 'Study database design and management',
          'code' => 'IK-DBS002',
          'credit_value' => 5,
          'teacher_id' => $teacher1->id,
      ]);

      Subject::create([
          'name' => 'Software Engineering',
          'description' => 'Learn software development methodologies',
          'code' => 'IK-SWE003',
          'credit_value' => 7,
          'teacher_id' => $teacher2->id,
      ]);

      Subject::create([
          'name' => 'Computer Networks',
          'description' => 'Study network protocols and architecture',
          'code' => 'IK-NET004',
          'credit_value' => 6,
          'teacher_id' => $teacher2->id,
      ]);
    }
} 