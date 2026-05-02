@extends('layouts.app')

@section('title', 'Edit Vacancy')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 kiu-form-narrow">
            <div class="d-flex justify-content-between align-items-center mb-3 anim-fade-up">
                <div style="min-width:0;">
                    <h1 class="h2 fw-bold mb-1 kiu-title">Edit Vacancy</h1>
                    <div class="text-white-75 text-truncate">{{ $vacancy->title }}</div>
                </div>
                <a class="btn btn-kiu-soft" href="{{ route('vacancies.show', $vacancy) }}">Back</a>
            </div>

            <div class="kiu-card p-4 anim-fade-up">
                <form method="POST" action="{{ route('vacancies.update', $vacancy) }}">
                    @csrf
                    @method('PUT')

                    @include('vacancies._form', ['vacancy' => $vacancy])

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-kiu" type="submit">Update Vacancy</button>
                        <a class="btn btn-kiu-soft" href="{{ route('vacancies.show', $vacancy) }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
