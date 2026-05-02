@extends('layouts.app')

@section('title', 'Career Office Dashboard')

@section('content')
    <div class="kiu-card kiu-card-pad mb-3 anim-fade-up">
        <div>
            <h1 class="h3 fw-bold mb-1 kiu-title">Career Office Dashboard</h1>
            <div class="kiu-meta">Manage vacancies, student profiles, applications, and internal tasks from one clean workspace.</div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4 anim-fade-up">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small text-white-75">Total Vacancies</div>
                <div class="display-6 fw-bold mb-0">{{ $stats['vacancies_total'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 anim-fade-up anim-delay-1">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small text-white-75">Pending Vacancies</div>
                <div class="display-6 fw-bold mb-0">{{ $stats['vacancies_pending'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 anim-fade-up anim-delay-2">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small text-white-75">Completed Vacancies</div>
                <div class="display-6 fw-bold mb-0">{{ $stats['vacancies_done'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 anim-fade-up">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small text-white-75">Applications</div>
                <div class="display-6 fw-bold mb-0">{{ $stats['applications_total'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 anim-fade-up anim-delay-1">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small text-white-75">Student Profiles</div>
                <div class="display-6 fw-bold mb-0">{{ $stats['students_total'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4 anim-fade-up anim-delay-2">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small text-white-75">Career Office Tasks</div>
                <div class="display-6 fw-bold mb-0">{{ $stats['tasks_total'] }}</div>
                <div class="small text-white-65 mt-1">Due this week (pending): {{ $stats['tasks_due_week'] }}</div>
            </div>
        </div>
    </div>

    <div class="kiu-card kiu-card-pad anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="fw-bold">Recent vacancies</div>
            <a class="btn btn-kiu-soft btn-kiu-sm" href="{{ route('vacancies.index') }}">Open Vacancy Management</a>
        </div>
        <div class="table-responsive">
            <table class="table table-dashboard align-middle mb-0">
                <thead>
                <tr>
                    <th>Title</th>
                    <th>Company</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recentVacancies as $v)
                    <tr>
                        <td class="table-dashboard-title">{{ $v->title }}</td>
                        <td class="table-dashboard-cell">{{ $v->company }}</td>
                        <td class="table-dashboard-cell">{{ $v->deadline->format('Y-m-d') }}</td>
                        <td>
                            <span class="kiu-badge {{ $v->status === 'done' ? 'kiu-badge-closed' : 'kiu-badge-open' }}">
                                {{ $v->status === 'done' ? 'Done' : 'Pending' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-kiu-neutral btn-kiu-sm" href="{{ route('vacancies.show', $v) }}">View</a>
                            <a class="btn btn-kiu-soft btn-kiu-sm" href="{{ route('vacancies.edit', $v) }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-white-75">No vacancies yet. Add one from Vacancy Management.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
