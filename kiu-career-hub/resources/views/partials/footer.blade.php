<footer class="py-4 mt-5" style="border-top: 1px solid var(--border); color: rgba(234,240,255,.62); background: rgba(5,11,29,.45);">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="small">© 2026 KIU Career Hub — Career Office Admin Panel. Midterm project.</div>
        <div class="small">
            @auth
                <a class="text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
                <span class="mx-2">·</span>
                <a class="text-decoration-none" href="{{ route('vacancies.index') }}">Vacancies</a>
                <span class="mx-2">·</span>
                <a class="text-decoration-none" href="{{ route('students.index') }}">Students</a>
                <span class="mx-2">·</span>
                <a class="text-decoration-none" href="{{ route('applications.index') }}">Applications</a>
                <span class="mx-2">·</span>
                <a class="text-decoration-none" href="{{ route('tasks.index') }}">Career Office Tasks</a>
            @else
                <span class="text-white-65">Internal system — sign in to continue.</span>
            @endauth
        </div>
    </div>
</footer>
