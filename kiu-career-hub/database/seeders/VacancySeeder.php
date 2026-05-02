<?php

namespace Database\Seeders;

use App\Models\Vacancy;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VacancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Frontend Developer Intern',
                'company' => 'Codevelop',
                'description' => "Join a student-friendly team to build modern UIs.\n\nTasks: components, layouts, and small features.",
                'required_skills' => 'HTML, CSS, JavaScript, React',
                'location' => 'Remote / Tbilisi',
                'type' => 'Internship',
                'status' => 'pending',
                'deadline' => '2026-05-20',
            ],
            [
                'title' => 'Junior Laravel Developer',
                'company' => 'Digital Lab Georgia',
                'description' => "Work on Laravel features and Blade views.\n\nTasks: CRUD modules, validations, and UI polishing.",
                'required_skills' => 'PHP, Laravel, MySQL, Blade',
                'location' => 'Tbilisi',
                'type' => 'Part-time',
                'status' => 'pending',
                'deadline' => '2026-05-25',
            ],
            [
                'title' => 'QA Tester Intern',
                'company' => 'Softline Academy',
                'description' => "Learn testing fundamentals and write clear bug reports.\n\nBonus: basic automation understanding.",
                'required_skills' => 'Manual Testing, Bug Reports, Selenium Basics',
                'location' => 'Remote',
                'type' => 'Internship',
                'status' => 'pending',
                'deadline' => '2026-05-18',
            ],
            [
                'title' => 'UI/UX Assistant',
                'company' => 'Creative Studio',
                'description' => "Support UI/UX tasks: wireframes, prototypes, and user research notes.",
                'required_skills' => 'Figma, Wireframes, User Research',
                'location' => 'Hybrid',
                'type' => 'Part-time',
                'status' => 'pending',
                'deadline' => '2026-05-10',
            ],
        ];

        foreach ($items as $item) {
            Vacancy::updateOrCreate(
                ['title' => $item['title'], 'company' => $item['company']],
                $item
            );
        }
    }
}
