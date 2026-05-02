<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VacancyController extends Controller
{
    public const ALLOWED_TYPES = ['Internship', 'Part-time', 'Full-time', 'Remote'];

    /**
     * Vacancy Management — list with search, status filter, type filter, pagination.
     */
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $q = $request->string('q')->toString();
        $type = $request->string('type')->toString();

        $vacanciesQuery = Vacancy::query();

        if (in_array($status, ['pending', 'done'], true)) {
            $vacanciesQuery->where('status', $status);
        }

        if (in_array($type, self::ALLOWED_TYPES, true)) {
            $vacanciesQuery->where('type', $type);
        }

        if ($q !== '') {
            $vacanciesQuery->where(function ($query) use ($q) {
                $query
                    ->where('title', 'like', "%{$q}%")
                    ->orWhere('company', 'like', "%{$q}%")
                    ->orWhere('required_skills', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }

        $vacancies = $vacanciesQuery
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('vacancies.index', [
            'vacancies' => $vacancies,
            'status' => $status,
            'q' => $q,
            'type' => $type,
            'allowedTypes' => self::ALLOWED_TYPES,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vacancies.create', [
            'vacancy' => new Vacancy(['status' => 'pending']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Midterm requirement: status is saved as pending/done (UI shows Open/Closed)
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'required_skills' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'deadline' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'done'])],
        ]);

        $validated['status'] = $validated['status'] ?? 'pending';

        $vacancy = Vacancy::create($validated);

        return redirect()
            ->route('vacancies.show', $vacancy)
            ->with('success', 'Vacancy created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vacancy $vacancy)
    {
        $vacancy->load(['applications.student']);

        return view('vacancies.show', [
            'vacancy' => $vacancy,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vacancy $vacancy)
    {
        return view('vacancies.edit', [
            'vacancy' => $vacancy,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacancy $vacancy)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'required_skills' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'done'])],
            'deadline' => ['required', 'date'],
        ]);

        $vacancy->update($validated);

        return redirect()
            ->route('vacancies.show', $vacancy)
            ->with('success', 'Vacancy updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return redirect()
            ->route('vacancies.index')
            ->with('success', 'Vacancy deleted successfully.');
    }

    public function toggleStatus(Vacancy $vacancy)
    {
        $vacancy->update([
            'status' => $vacancy->status === 'done' ? 'pending' : 'done',
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'id' => $vacancy->id,
                'status' => $vacancy->status,
                'deadline' => $vacancy->deadline->format('Y-m-d'),
            ]);
        }

        return back()->with('success', 'Vacancy status updated.');
    }
}
