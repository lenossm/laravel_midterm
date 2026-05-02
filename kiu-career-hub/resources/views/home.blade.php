@extends('layouts.app')

@section('title', 'KIU Career Hub')

@section('content')
    <section class="kiu-bg-gradient kiu-card p-4 p-lg-5 overflow-hidden">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-6">
                <div class="d-inline-flex align-items-center gap-2 kiu-card px-3 py-2 anim-fade-in" style="border-radius: 999px;">
                    <img src="{{ asset('images/logo_64.png') }}" alt="KIU Career Hub" style="height:22px;width:auto;">
                    <span class="fw-semibold text-white-75">Career Office Admin Panel</span>
                </div>

                <h1 class="display-5 fw-bold mt-3 mb-3 anim-fade-up" style="letter-spacing:-0.03em; line-height:1.05;">
                    Career Office<br>Management System
                </h1>

                <p class="fs-6 mb-4 anim-fade-up anim-delay-2 text-white-75" style="max-width: 54ch;">
                    Manage vacancies, applications, student profiles, and internal career office tasks in one organized Laravel dashboard.
                    Track deadlines, update statuses, and keep KIU career opportunities clear and structured.
                </p>

                <p class="small text-white-65 anim-fade-up anim-delay-2 mb-4" style="max-width: 54ch;">
                    <strong>Midterm scope:</strong> internal admin prototype. A full role-based portal (company accounts, student self-service, approvals)
                    can build on this later.
                </p>

                <div class="d-flex flex-wrap gap-2 anim-fade-up anim-delay-3">
                    @auth
                        <a class="btn btn-kiu" href="{{ route('dashboard') }}">Open Dashboard</a>
                        <a class="btn btn-kiu-soft" href="{{ route('vacancies.index') }}">View Vacancies</a>
                    @else
                        <a class="btn btn-kiu" href="{{ route('login') }}">Sign in to Dashboard</a>
                        <a class="btn btn-kiu-soft" href="{{ route('login') }}">View Vacancies</a>
                    @endauth
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="kiu-card p-4 kiu-lift anim-slide-in-right" style="box-shadow: var(--shadow-lg);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="fw-semibold">Today’s overview</div>
                        <span class="kiu-badge" style="background: var(--accent-soft); border-color: rgba(37,99,235,.28);">Live</span>
                    </div>

                    <div class="vstack gap-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-white-75">Pending vacancies</span>
                            <span class="fw-bold">{{ $stats['vacancies_pending'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-white-75">Applications</span>
                            <span class="fw-bold">{{ $stats['applications_total'] ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-white-75">Tasks due this week</span>
                            <span class="fw-bold">{{ $stats['tasks_due_week'] ?? 0 }}</span>
                        </div>
                        <div class="kiu-divider my-1"></div>
                        <div>
                            <div class="small text-white-65 text-uppercase mb-1" style="letter-spacing:.06em;">Recent vacancy</div>
                            @if(!empty($featuredVacancy))
                                <div class="fw-bold">{{ $featuredVacancy->title }}</div>
                                <div class="small text-white-75">Status: Pending · Deadline {{ $featuredVacancy->deadline->format('M j') }}</div>
                            @else
                                <div class="text-white-75 small">No pending vacancies yet. Add one after sign-in.</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="kiu-card p-3 mt-3 anim-fade-up anim-delay-4">
                    <div class="small text-white-65 text-uppercase mb-1" style="letter-spacing:.06em;">Directory</div>
                    <div class="fw-semibold">{{ $students_total ?? 0 }} student profiles on file</div>
                    <div class="small text-white-75">Used when recording applications and matching opportunities.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-4">
        <h2 class="h4 fw-bold mb-3 anim-fade-up">A clean admin workspace</h2>
        <p class="text-white-75 mb-3 anim-fade-up" style="max-width: 70ch;">
            A clean admin workspace for managing KIU student career opportunities.
            Create vacancies, track deadlines, review student applications, and organize career office tasks with a simple <strong>pending / done</strong> workflow.
        </p>
        <div class="row g-3">
            <div class="col-12 col-lg-4">
                <div class="kiu-card p-4 kiu-lift anim-fade-up">
                    <div class="kiu-badge" style="width: fit-content;">Vacancies</div>
                    <div class="fw-bold mt-3 mb-1">Vacancy Management</div>
                    <div class="text-white-75">CRUD, search, filters, pagination, and AJAX status toggle.</div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="kiu-card p-4 kiu-lift anim-fade-up anim-delay-1">
                    <div class="kiu-badge" style="width: fit-content;">People</div>
                    <div class="fw-bold mt-3 mb-1">Profiles &amp; applications</div>
                    <div class="text-white-75">Maintain sample student profiles and review submitted applications.</div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="kiu-card p-4 kiu-lift anim-fade-up anim-delay-2">
                    <div class="kiu-badge" style="width: fit-content;">Tasks</div>
                    <div class="fw-bold mt-3 mb-1">Career Office Tasks</div>
                    <div class="text-white-75">TODO module for internal deadlines and follow-ups.</div>
                </div>
            </div>
        </div>
    </section>
@endsection
