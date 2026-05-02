<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Student;
use App\Models\Task;
use App\Models\Vacancy;

class HomeController extends Controller
{
    public function index()
    {
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $pendingVacancies = Vacancy::query()->where('status', 'pending')->count();
        $featuredVacancy = Vacancy::query()
            ->where('status', 'pending')
            ->orderBy('deadline')
            ->first();

        return view('home', [
            'stats' => [
                'vacancies_pending' => $pendingVacancies,
                'applications_total' => Application::query()->count(),
                'tasks_due_week' => Task::query()
                    ->where('status', 'pending')
                    ->whereBetween('deadline', [$weekStart, $weekEnd])
                    ->count(),
            ],
            'featuredVacancy' => $featuredVacancy,
            'students_total' => Student::query()->count(),
        ]);
    }
}
