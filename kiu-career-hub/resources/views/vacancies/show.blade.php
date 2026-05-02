@extends('layouts.app')

@section('title', $vacancy->title)

@section('content')
    <div class="kiu-card p-4 mb-3 anim-fade-up" data-vacancy-id="{{ $vacancy->id }}">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div style="min-width:0;">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <a class="btn btn-kiu-ghost" href="{{ route('vacancies.index') }}">Back</a>
                    <span class="kiu-badge {{ $vacancy->status === 'done' ? 'kiu-badge-closed' : 'kiu-badge-open' }}" data-role="status-badge">
                        {{ $vacancy->status === 'done' ? 'Done' : 'Pending' }}
                    </span>
                    <span class="kiu-badge">{{ $vacancy->company }}</span>
                    <span class="kiu-badge">{{ $vacancy->location }}</span>
                    <span class="kiu-badge">{{ $vacancy->type }}</span>
                    <span class="kiu-badge">Deadline {{ $vacancy->deadline->format('Y-m-d') }}</span>
                </div>
                <h1 class="display-6 fw-bold mb-1 text-truncate">{{ $vacancy->title }}</h1>
                <div class="text-white-75">Vacancy record · Pending = open · Done = closed</div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-kiu-soft" href="{{ route('vacancies.apply', $vacancy) }}">Record application</a>
                <form method="POST" action="{{ route('vacancies.toggleStatus', $vacancy) }}" class="js-toggle-status">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-kiu-status-toggle" type="submit" data-role="toggle-button">
                        {{ $vacancy->status === 'done' ? 'Reopen' : 'Mark as Done' }}
                    </button>
                </form>
                <a class="btn btn-kiu-neutral" href="{{ route('vacancies.edit', $vacancy) }}">Edit</a>
                <form method="POST" action="{{ route('vacancies.destroy', $vacancy) }}" onsubmit="return confirm('Delete this vacancy?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-kiu-danger-outline" type="submit">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <div class="kiu-card p-4 anim-fade-up">
            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    <div class="small mb-2 text-white-75">Description</div>
                    <div class="fs-6" style="white-space: pre-wrap;">{{ $vacancy->description }}</div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="small mb-2 text-white-75">Required skills</div>
                    <div class="fs-6" style="white-space: pre-wrap;">{{ $vacancy->required_skills }}</div>
                </div>
            </div>
    </div>

    <div class="kiu-card p-4 mt-3 anim-fade-up">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="fw-bold">Applications</div>
                <span class="kiu-badge">{{ $vacancy->applications->count() }} total</span>
            </div>

            @if($vacancy->applications->isEmpty())
                <div class="text-white-75">No applications yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-dashboard align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Student</th>
                            <th>Status</th>
                            <th class="text-end">Submitted</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($vacancy->applications as $app)
                            <tr>
                                <td>
                                    <a class="text-decoration-none table-dashboard-link" href="{{ route('students.show', $app->student) }}">{{ $app->student->full_name }}</a>
                                    <div class="small table-dashboard-muted">{{ $app->student->faculty }}</div>
                                </td>
                                <td><span class="kiu-badge">{{ ucfirst($app->status) }}</span></td>
                                <td class="text-end text-white-75">{{ $app->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
@endsection
