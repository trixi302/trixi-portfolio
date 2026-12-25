<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use App\Models\VisitorMessage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'trixi.ilola@carsu.edu.ph'],
            [
                'name' => 'Trixi P. Ilola',
                'password' => 'password',
                'is_owner' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'guest@example.com'],
            [
                'name' => 'Guest Student',
                'password' => 'password',
                'is_owner' => false,
                'email_verified_at' => now(),
            ]
        );

        $initialProjects = [
            [
                'title' => 'Personal Portfolio',
                'description' => 'This website! It introduces me, lists my skills, and shows my projects in one clean portfolio.',
                'category' => 'Web Development',
                'tech_stack' => 'HTML, CSS, Vue, Laravel',
                'thumbnail_path' => '/images/PORTFOLIO.png',
                'project_url' => 'https://github.com/trixi302/ilola-project',
            ],
            [
                'title' => 'Poster Design',
                'description' => 'A school event poster that I designed using clean layouts, color harmony, and typography.',
                'category' => 'Graphic Design',
                'tech_stack' => 'Canva',
                'thumbnail_path' => '/images/Poster.png',
                'project_url' => 'https://github.com/trixi302/ilola-project',
            ],
            [
                'title' => 'Simple Web Page',
                'description' => 'A beginner web page built in class to practice semantic headings, lists, links, and responsive layout.',
                'category' => 'Class Activity',
                'tech_stack' => 'HTML, CSS',
                'thumbnail_path' => '/images/Web Design.png',
                'project_url' => 'https://github.com/trixi302/ilola-project',
            ],
        ];

        foreach ($initialProjects as $item) {
            Project::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        VisitorMessage::firstOrCreate(
            ['sender_email' => 'classmate@carsu.edu.ph', 'subject' => 'Great Portfolio Design!'],
            [
                'sender_name' => 'CarSU Classmate',
                'body' => 'Hi Trixi! Love the plum and blush theme on your Laravel + Vue portfolio.',
                'is_read' => false,
            ]
        );
    }
}
