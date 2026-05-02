@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 anim-fade-up">
        <div>
            <h1 class="display-6 fw-bold mb-1">Edit Student Profile</h1>
            <div class="text-truncate text-white-75" style="max-width: 70vw;">{{ $student->full_name }}</div>
        </div>
        <a class="btn btn-kiu-soft" href="{{ route('students.show', $student) }}">Back</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="kiu-card p-4 anim-fade-up">
                <form method="POST" action="{{ route('students.update', $student) }}">
                    @csrf
                    @method('PUT')
                    @include('students._form', ['student' => $student])

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-kiu" type="submit">Update Profile</button>
                        <a class="btn btn-kiu-soft" href="{{ route('students.show', $student) }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

