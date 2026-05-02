<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Student;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    /**
     * Staff overview of applications.
     */
    public function index()
    {
        $applications = Application::query()
            ->with(['student', 'vacancy'])
            ->orderByDesc('id')
            ->paginate(12);

        return view('applications.index', [
            'applications' => $applications,
        ]);
    }

    public function create(Vacancy $vacancy)
    {
        // Application needs a student profile. Keep it simple for midterm demo.
        $students = Student::query()->orderBy('full_name')->get();

        return view('applications.create', [
            'vacancy' => $vacancy,
            'students' => $students,
        ]);
    }

    public function store(Request $request, Vacancy $vacancy)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')],
            'cover_letter' => ['required', 'string'],
        ]);

        // Default status is "pending" (can be extended later in final project)
        Application::create([
            'student_id' => $validated['student_id'],
            'vacancy_id' => $vacancy->id,
            'cover_letter' => $validated['cover_letter'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('applications.index')
            ->with('success', 'Application submitted successfully.');
    }
}

