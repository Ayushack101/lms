<?php

namespace Database\Seeders;

use App\Models\Classes;
use App\Models\User;
use App\Models\Content;
use App\Models\Section;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Content
        |--------------------------------------------------------------------------
        */

        $contents = [
            [
                'content_name' => 'Supplement',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Capstone Project',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Bridge Course',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Software Download Link',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Practice Worksheet Student',
                'allow' => 'student',
            ],
            [
                'content_name' => 'Practice Worksheet Teacher',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Test Paper Generator',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'E-book',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Lesson Plan',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Answer Key',
                'allow' => 'teacher',
            ],
            [
                'content_name' => 'Topic Animation',
                'allow' => 'both',
            ],
        ];

        foreach ($contents as $content) {
            Content::updateOrCreate(
                ['content_name' => $content['content_name']],
                ['allow' => $content['allow']]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Admin User
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            ['email' => 'admin123@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin123$bakugo'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Class
          $classes = [
            ['class_name' => 'Class 1', 'class_position' => '1'],
            ['class_name' => 'Class 2', 'class_position' => '2'],
            ['class_name' => 'Class 3', 'class_position' => '3'],
            ['class_name' => 'Class 4', 'class_position' => '4'],
            ['class_name' => 'Class 5', 'class_position' => '5'],
            ['class_name' => 'Class 6', 'class_position' => '6'],
            ['class_name' => 'Class 7', 'class_position' => '7'],
            ['class_name' => 'Class 8', 'class_position' => '8'],
        ];

        foreach ($classes as $classData) {

            $class = Classes::firstOrCreate(
                ['class_name' => $classData['class_name']],
                ['class_position' => $classData['class_position']]
            );

            $sections = ['A', 'B', 'C', 'D'];

            foreach ($sections as $sectionName) {
                Section::firstOrCreate([
                    'class_id' => $class->id,
                    'section_name' => $sectionName,
                ]);
            }
        }

    }
}
