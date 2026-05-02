@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="kiu-card p-4 anim-fade-up">
                <div class="d-flex align-items-center gap-2 mb-3 position-relative">
                    <div>
                        <div class="fw-bold fs-4">Sign in to KIU Career Hub</div>
                        <div class="text-white-75">Career Office admin access — manage vacancies, profiles, applications, and tasks.</div>
                    </div>
                </div>

                <div class="kiu-card p-3 mb-3" style="border-radius: 16px;">
                    <div class="small text-white-75 fw-semibold mb-1"><i class="bi bi-person-badge me-1"></i> Demo account</div>
                    <div class="small text-white-75">Email: <span class="fw-semibold">admin@kiu.test</span></div>
                    <div class="small text-white-75">Password: <span class="fw-semibold">password</span></div>
                    <div class="small text-white-65 mt-2 mb-0">The password field does not auto-fill — type <span class="fw-semibold">password</span> or use the button below.</div>
                </div>

                <button type="button" class="btn btn-kiu-soft w-100 mb-3" id="kiuFillDemoLogin">Fill demo email &amp; password</button>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-3 position-relative" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Password</label>
                        <input id="password" name="password" type="password" class="form-control" placeholder="password" autocomplete="current-password" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a class="text-decoration-none text-white-75" href="{{ route('home') }}">Back to home</a>
                    </div>

                    <button class="btn btn-kiu w-100" type="submit">Sign in</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('kiuFillDemoLogin')?.addEventListener('click', function () {
            var email = document.getElementById('email');
            var pass = document.getElementById('password');
            if (email) email.value = 'admin@kiu.test';
            if (pass) pass.value = 'password';
        });
    </script>
@endsection
