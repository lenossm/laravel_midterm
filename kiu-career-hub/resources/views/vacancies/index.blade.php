@extends('layouts.app')

@section('title', 'Vacancy Management')

@section('content')
    <div class="kiu-card kiu-card-pad mb-3 anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1 kiu-title">Vacancy Management</h1>
                <div class="kiu-meta">Create, edit, search, filter, and close career opportunities for KIU students.</div>
                <div class="small text-white-65 mt-2 mb-0">Pending = active/open opportunity · Done = closed/completed opportunity.</div>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <form class="d-flex gap-2" method="GET" action="{{ route('vacancies.index') }}">
                    @if(in_array($status, ['pending', 'done'], true))
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    @if(in_array($type ?? '', $allowedTypes ?? [], true))
                        <input type="hidden" name="type" value="{{ $type }}">
                    @endif
                    <div class="input-group kiu-input-group">
                        <input class="form-control" name="q" value="{{ $q }}" placeholder="Search by title, company, or skills...">
                    </div>
                    <button class="btn btn-kiu-soft" type="submit">Search</button>
                </form>
                <a class="btn btn-kiu" href="{{ route('vacancies.create') }}">+ Add Vacancy</a>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-3 align-items-center">
            <a class="btn btn-kiu-ghost {{ $status === '' ? 'active' : '' }}" href="{{ route('vacancies.index', array_filter(['q' => $q, 'type' => in_array($type ?? '', $allowedTypes ?? [], true) ? $type : null])) }}">All</a>
            <a class="btn btn-kiu-ghost {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('vacancies.index', array_filter(['status' => 'pending', 'q' => $q, 'type' => in_array($type ?? '', $allowedTypes ?? [], true) ? $type : null])) }}">Pending</a>
            <a class="btn btn-kiu-ghost {{ $status === 'done' ? 'active' : '' }}" href="{{ route('vacancies.index', array_filter(['status' => 'done', 'q' => $q, 'type' => in_array($type ?? '', $allowedTypes ?? [], true) ? $type : null])) }}">Done</a>

            <form class="ms-auto d-flex gap-2" method="GET" action="{{ route('vacancies.index') }}">
                @if(in_array($status, ['pending', 'done'], true))
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                @if($q !== '')
                    <input type="hidden" name="q" value="{{ $q }}">
                @endif
                <select class="form-select" name="type" onchange="this.form.submit()" style="width: 190px;">
                    <option value="">All Types</option>
                    @foreach(($allowedTypes ?? []) as $t)
                        <option value="{{ $t }}" @selected(($type ?? '') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if($vacancies->count() > 0)
            <div class="small text-white-65 mt-3 mb-0">
                @if($q !== '')
                    Showing results for “{{ $q }}” ·
                @endif
                {{ $vacancies->total() }} {{ $vacancies->total() === 1 ? 'vacancy' : 'vacancies' }} found
            </div>
        @endif
    </div>

    <div class="row g-3">
        @forelse($vacancies as $vacancy)
            <div class="col-12 col-lg-6 anim-fade-up">
                <div class="kiu-card kiu-lift h-100" data-vacancy-id="{{ $vacancy->id }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div style="min-width:0;">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="kiu-badge {{ $vacancy->status === 'done' ? 'kiu-badge-closed' : 'kiu-badge-open' }}" data-role="status-badge">
                                        {{ $vacancy->status === 'done' ? 'Done' : 'Pending' }}
                                    </span>
                                    <span class="kiu-badge">{{ $vacancy->type }}</span>
                                </div>

                                <div class="fw-bold fs-5 mb-2 kiu-clamp-1">
                                    <a class="text-decoration-none vacancy-card-title" href="{{ route('vacancies.show', $vacancy) }}">{{ $vacancy->title }}</a>
                                </div>
                                <div class="small text-white-65 text-uppercase" style="letter-spacing:.04em;font-size:.72rem;">Company</div>
                                <div class="small text-white-75 kiu-clamp-1 mb-2">{{ $vacancy->company }}</div>
                                <div class="small text-white-65 text-uppercase" style="letter-spacing:.04em;font-size:.72rem;">Location</div>
                                <div class="small text-white-75 kiu-clamp-1 mb-2">{{ $vacancy->location }}</div>
                                <div class="small text-white-65 text-uppercase" style="letter-spacing:.04em;font-size:.72rem;">Deadline</div>
                                <div class="small text-white-75 mb-2"><i class="bi bi-calendar2-week me-1"></i>{{ $vacancy->deadline->format('Y-m-d') }}</div>
                                <div class="mt-2 text-white-75 kiu-clamp-2">{{ $vacancy->description }}</div>
                                <div class="small text-white-65 text-uppercase mt-2" style="letter-spacing:.04em;font-size:.72rem;">Skills</div>
                                <div class="small text-white-75 kiu-clamp-2">{{ $vacancy->required_skills }}</div>
                            </div>

                            <a class="btn btn-kiu-neutral btn-kiu-sm" href="{{ route('vacancies.show', $vacancy) }}">View</a>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-0">
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-kiu-neutral btn-kiu-sm" href="{{ route('vacancies.show', $vacancy) }}">View</a>
                            <a class="btn btn-kiu-soft btn-kiu-sm" href="{{ route('vacancies.apply', $vacancy) }}">Record application</a>
                            <form method="POST" action="{{ route('vacancies.toggleStatus', $vacancy) }}" class="js-toggle-status">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-kiu-status-toggle btn-kiu-sm" type="submit" data-role="toggle-button">
                                    {{ $vacancy->status === 'done' ? 'Reopen' : 'Mark as Done' }}
                                </button>
                            </form>
                            <a class="btn btn-kiu-neutral btn-kiu-sm" href="{{ route('vacancies.edit', $vacancy) }}">Edit</a>
                            <form method="POST" action="{{ route('vacancies.destroy', $vacancy) }}" onsubmit="return confirm('Delete this vacancy?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-kiu-danger-outline btn-kiu-sm" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 anim-fade-up">
                <div class="kiu-card p-5 text-center">
                    <div class="fw-semibold">No vacancies found</div>
                    <div class="mb-3 text-white-75">Try clearing filters or adjusting your search.</div>
                    <a class="btn btn-kiu" href="{{ route('vacancies.create') }}">+ Add Vacancy</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($vacancies->count() > 0)
        <div class="mt-3 anim-fade-up">
            {{ $vacancies->withQueryString()->links('pagination::bootstrap-5') }}
            <div class="small text-white-65 mt-2">
                Page {{ $vacancies->currentPage() }} of {{ max(1, $vacancies->lastPage()) }}
                · Showing {{ $vacancies->firstItem() ?? 0 }}–{{ $vacancies->lastItem() ?? 0 }} of {{ $vacancies->total() }}
            </div>
        </div>
    @endif
@endsection
