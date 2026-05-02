@extends('layouts.app')

@section('title', 'New Career Office Task')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 anim-fade-up">
        <div>
            <h1 class="display-6 fw-bold mb-1">New task</h1>
            <div class="text-white-75">Add a career office task with a deadline.</div>
        </div>
        <a class="btn btn-kiu-soft" href="{{ route('tasks.index') }}"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="kiu-card p-4 anim-fade-up">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    @include('tasks._form', ['task' => $task])

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-kiu" type="submit"><i class="bi bi-check2-circle me-1"></i> Save task</button>
                        <a class="btn btn-kiu-soft" href="{{ route('tasks.index') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

