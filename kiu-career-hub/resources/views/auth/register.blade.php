@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="kiu-card p-4 anim-fade-up">
                <div class="d-flex align-items-center gap-2 mb-3 position-relative">
                    <div>
                        <div class="fw-bold fs-4">Register</div>
                        <div class="text-white-75">Create a staff account for the Career Office admin workspace (vacancies, profiles, applications, tasks).</div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-3 position-relative" method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="name">Name</label>
                        <input id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Password</label>
                        <input id="password" name="password" type="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
                    </div>

                    <button class="btn btn-kiu w-100" type="submit">Create account</button>
                    <div class="text-center mt-3">
                        <a class="text-decoration-none" href="{{ route('login') }}">Already have an account? Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

