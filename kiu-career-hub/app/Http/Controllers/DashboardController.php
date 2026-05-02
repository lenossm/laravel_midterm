<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Student;
use App\Models\Task;
use App\Models\Vacancy;

class DashboardController extends Controller
{
    public function index()
    {
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        return view('dashboard', [
            'stats' => [
                'vacancies_total' => Vacancy::query()->count(),
                'vacancies_pending' => Vacancy::query()->where('status', 'pending')->count(),
                'vacancies_done' => Vacancy::query()->where('status', 'done')->count(),
                'applications_total' => Application::query()->count(),
                'students_total' => Student::query()->count(),
                'tasks_total' => Task::query()->count(),
                'tasks_due_week' => Task::query()
                    ->where('status', 'pending')
                    ->whereBetween('deadline', [$weekStart, $weekEnd])
                    ->count(),
            ],
            'recentVacancies' => Vacancy::query()
                ->orderBy('deadline')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
