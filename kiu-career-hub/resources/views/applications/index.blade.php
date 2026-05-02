@extends('layouts.app')

@section('title', 'Applications')

@section('content')
    <div class="kiu-card p-4 mb-3 anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Applications</h1>
                <div class="text-white-75">View applications submitted by students for available vacancies.</div>
            </div>
        </div>
    </div>

    <div class="kiu-card anim-fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dashboard align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Student</th>
                        <th>Vacancy</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th class="text-end">Submitted</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($applications as $app)
                        <tr style="border-top: 1px solid var(--border);">
                            <td>
                                <a class="text-decoration-none table-dashboard-link" href="{{ route('students.show', $app->student) }}">{{ $app->student->full_name }}</a>
                                <div class="small table-dashboard-muted">{{ $app->student->faculty }}</div>
                            </td>
                            <td>
                                <a class="text-decoration-none table-dashboard-link" href="{{ route('vacancies.show', $app->vacancy) }}">{{ $app->vacancy->title }}</a>
                            </td>
                            <td class="table-dashboard-cell">{{ $app->vacancy->company }}</td>
                            <td><span class="kiu-badge">{{ ucfirst($app->status) }}</span></td>
                            <td class="text-end table-dashboard-cell">{{ $app->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="fw-semibold">No applications yet.</div>
                                <div class="text-white-75 mb-3">Applications will appear here after students apply to vacancies.</div>
                                <a class="btn btn-kiu-soft" href="{{ route('vacancies.index') }}">Browse vacancies</a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($applications->count() > 0)
            <div class="card-body border-top" style="border-color: var(--border) !important;">
                {{ $applications->links('pagination::bootstrap-5') }}
                <div class="small text-white-65 mt-2">
                    Page {{ $applications->currentPage() }} of {{ max(1, $applications->lastPage()) }}
                    · Showing {{ $applications->firstItem() ?? 0 }}–{{ $applications->lastItem() ?? 0 }} of {{ $applications->total() }}
                </div>
            </div>
        @endif
    </div>
@endsection
