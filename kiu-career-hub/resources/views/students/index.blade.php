@extends('layouts.app')

@section('title', 'Student Profiles')

@section('content')
    <div class="kiu-card p-4 mb-3 anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Student Profiles</h1>
                <div class="text-white-75">Manage sample student profiles used for applications and career matching.</div>
            </div>
            <form class="d-flex gap-2" method="GET" action="{{ route('students.index') }}">
                <div class="input-group">
                    <input class="form-control" name="q" value="{{ $q }}" placeholder="Search name, faculty, skills">
                </div>
                <button class="btn btn-kiu-soft" type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse($students as $student)
            <div class="col-12 col-lg-6 anim-fade-up">
                <div class="kiu-card kiu-lift h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div style="min-width:0;">
                                <div class="fw-bold fs-5 text-truncate">{{ $student->full_name }}</div>
                                <div class="small text-white-75">{{ $student->faculty }}</div>
                                <div class="mt-2 text-white-75" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $student->short_bio }}
                                </div>
                                <div class="small mt-2 text-white-75" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    Skills: {{ $student->skills }}
                                </div>
                            </div>
                            <a class="btn btn-kiu-neutral btn-kiu-sm" href="{{ route('students.show', $student) }}">View</a>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-kiu" href="{{ route('students.show', $student) }}">View Profile</a>
                            <a class="btn btn-kiu-neutral" href="{{ route('students.edit', $student) }}">Edit</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this profile?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-kiu-danger-outline" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 anim-fade-up">
                <div class="kiu-card p-5 text-center">
                    <div class="fw-semibold">No student profiles yet.</div>
                    <div class="mb-3 text-white-75">Create the first student profile to start applying for vacancies.</div>
                    <a class="btn btn-kiu" href="{{ route('students.create') }}">Create Profile</a>
                </div>
            </div>
        @endforelse
    </div>

    @if($students->count() > 0)
        <div class="mt-3 anim-fade-up">
            {{ $students->withQueryString()->links('pagination::bootstrap-5') }}
            <div class="small text-white-65 mt-2">
                Page {{ $students->currentPage() }} of {{ max(1, $students->lastPage()) }}
                · Showing {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} of {{ $students->total() }}
            </div>
        </div>
    @endif
@endsection
