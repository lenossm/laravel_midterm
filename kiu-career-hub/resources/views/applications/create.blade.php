@extends('layouts.app')

@section('title', 'Record application')

@section('content')
    <div class="kiu-card p-4 mb-3 anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="text-white-75 mb-1">Record application for</div>
                <h1 class="h3 fw-bold mb-1">{{ $vacancy->title }}</h1>
                <div class="text-white-75">{{ $vacancy->company }} • {{ $vacancy->type }} • {{ $vacancy->location }}</div>
            </div>
            <a class="btn btn-kiu-soft" href="{{ route('vacancies.show', $vacancy) }}"><i class="bi bi-arrow-left me-1"></i> Back</a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="kiu-card p-4 anim-fade-up">
            @if($students->isEmpty())
                <div class="text-white-75">
                    No student profiles found. Create a profile first.
                </div>
                <div class="mt-3">
                    <a class="btn btn-kiu" href="{{ route('students.create') }}"><i class="bi bi-person-badge me-1"></i> Create Profile</a>
                </div>
            @else
                <form method="POST" action="{{ route('vacancies.apply.store', $vacancy) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="student_id">Choose Student Profile</label>
                        <select id="student_id" name="student_id" class="form-select" required>
                            <option value="" disabled selected>Select a profile</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ (string)old('student_id') === (string)$student->id ? 'selected' : '' }}>
                                    {{ $student->full_name }} — {{ $student->faculty }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="cover_letter">Cover Letter</label>
                        <textarea id="cover_letter" name="cover_letter" class="form-control" rows="7" required
                                  placeholder="Write a short cover letter...">{{ old('cover_letter') }}</textarea>
                        <div class="form-text">Keep it short. Mention your skills and why you’re a good fit.</div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-kiu" type="submit"><i class="bi bi-send me-1"></i> Submit Application</button>
                        <a class="btn btn-kiu-soft" href="{{ route('vacancies.show', $vacancy) }}">Cancel</a>
                    </div>
                </form>
            @endif
            </div>
        </div>
    </div>
@endsection

