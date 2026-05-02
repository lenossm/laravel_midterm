<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $studentsQuery = Student::query();
        if ($q !== '') {
            // Simple search for the midterm demo (name/faculty/skills)
            $studentsQuery->where(function ($query) use ($q) {
                $query
                    ->where('full_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('faculty', 'like', "%{$q}%")
                    ->orWhere('skills', 'like', "%{$q}%");
            });
        }

        $students = $studentsQuery
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('students.create', [
            'student' => new Student(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'faculty' => ['required', 'string', 'max:255'],
            'short_bio' => ['required', 'string'],
            'skills' => ['required', 'string'],
            'experience' => ['nullable', 'string'],
            'portfolio_link' => ['nullable', 'url', 'max:255'],
            'github_link' => ['nullable', 'url', 'max:255'],
            'linkedin_link' => ['nullable', 'url', 'max:255'],
        ]);

        $student = Student::create($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student profile created successfully.');
    }

    public function show(Student $student)
    {
        $student->load(['applications.vacancy']);

        return view('students.show', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $student->id],
            'faculty' => ['required', 'string', 'max:255'],
            'short_bio' => ['required', 'string'],
            'skills' => ['required', 'string'],
            'experience' => ['nullable', 'string'],
            'portfolio_link' => ['nullable', 'url', 'max:255'],
            'github_link' => ['nullable', 'url', 'max:255'],
            'linkedin_link' => ['nullable', 'url', 'max:255'],
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student profile updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student profile deleted successfully.');
    }
}

