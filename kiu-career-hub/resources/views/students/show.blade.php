@extends('layouts.app')

@section('title', $student->full_name)

@section('content')
    @php
        $initials = collect(preg_split('/\s+/', trim($student->full_name)))
            ->filter()
            ->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->join('');
    @endphp

    <div class="kiu-card p-4 mb-3 anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div style="min-width:0;">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <a class="btn btn-kiu-ghost" href="{{ route('students.index') }}"><i class="bi bi-arrow-left"></i> Back</a>
                    <span class="kiu-badge"><i class="bi bi-mortarboard"></i> {{ $student->faculty }}</span>
                    <span class="kiu-badge"><i class="bi bi-envelope"></i> {{ $student->email }}</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="kiu-avatar">{{ $initials }}</div>
                    <div style="min-width:0;">
                        <h1 class="display-6 fw-bold mb-1 text-truncate">{{ $student->full_name }}</h1>
                        <div style="color: rgba(71,85,105,.92);">Student profile</div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if($student->github_link)
                    <a class="btn btn-kiu-soft" target="_blank" rel="noopener" href="{{ $student->github_link }}"><i class="bi bi-github me-1"></i> GitHub</a>
                @endif
                @if($student->linkedin_link)
                    <a class="btn btn-kiu-soft" target="_blank" rel="noopener" href="{{ $student->linkedin_link }}"><i class="bi bi-linkedin me-1"></i> LinkedIn</a>
                @endif
                @if($student->portfolio_link)
                    <a class="btn btn-kiu-soft" target="_blank" rel="noopener" href="{{ $student->portfolio_link }}"><i class="bi bi-link-45deg me-1"></i> Portfolio</a>
                @endif
                <a class="btn btn-kiu" href="{{ route('students.edit', $student) }}"><i class="bi bi-pencil-square me-1"></i> Edit</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7 anim-fade-up">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small mb-2" style="color: rgba(71,85,105,.92);"><i class="bi bi-person-lines-fill me-1"></i> About</div>
                <div style="white-space: pre-wrap;">{{ $student->short_bio }}</div>
                <div class="small mt-4 mb-2" style="color: rgba(71,85,105,.92);"><i class="bi bi-stars me-1"></i> Skills</div>
                <div style="white-space: pre-wrap;">{{ $student->skills }}</div>
            </div>
        </div>
        <div class="col-12 col-lg-5 anim-fade-up anim-delay-1">
            <div class="kiu-card p-4 kiu-lift h-100">
                <div class="small mb-2" style="color: rgba(71,85,105,.92);"><i class="bi bi-briefcase me-1"></i> Experience</div>
                <div style="color: rgba(71,85,105,.92); white-space: pre-wrap;">{{ $student->experience ?: '—' }}</div>
            </div>
        </div>
    </div>

    <div class="kiu-card p-4 mt-3 anim-fade-up">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="fw-bold">Submitted applications</div>
                <span class="kiu-badge">{{ $student->applications->count() }} total</span>
            </div>

            @if($student->applications->isEmpty())
                <div style="color: rgba(71,85,105,.92);">No applications yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Vacancy</th>
                            <th>Status</th>
                            <th class="text-end">Submitted</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($student->applications as $app)
                            <tr>
                                <td>
                                    <a class="text-decoration-none" href="{{ route('vacancies.show', $app->vacancy) }}">{{ $app->vacancy->title }}</a>
                                    <div class="small" style="color: rgba(71,85,105,.90);">{{ $app->vacancy->company }}</div>
                                </td>
                                <td><span class="kiu-badge">{{ ucfirst($app->status) }}</span></td>
                                <td class="text-end" style="color: rgba(71,85,105,.90);">{{ $app->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
@endsection

