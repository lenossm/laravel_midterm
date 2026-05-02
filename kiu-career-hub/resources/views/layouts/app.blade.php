<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KIU Career Hub')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@include('partials.navbar')

<main class="container py-4">
    @include('partials.flash')
    @yield('content')
</main>

<div class="kiu-toast" aria-live="polite" aria-atomic="true">
    <div id="appToast" class="toast align-items-center" role="status">
        <div class="d-flex">
            <div class="toast-body" id="appToastBody">Updated.</div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const toastEl = document.getElementById('appToast');
        const toastBody = document.getElementById('appToastBody');
        const toast = toastEl ? bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 1600 }) : null;

        function showToast(message) {
            if (!toast || !toastBody) return;
            toastBody.textContent = message;
            toast.show();
        }

        document.addEventListener('submit', async (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const isVacancyToggle = form.classList.contains('js-toggle-status');
            const isTaskToggle = form.classList.contains('js-toggle-task-status');
            if (!isVacancyToggle && !isTaskToggle) return;

            e.preventDefault();

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf ?? '',
                    },
                    body: new FormData(form),
                });

                if (!res.ok) {
                    showToast('Could not update status.');
                    return;
                }

                const data = await res.json();
                const itemId = String(data.id);
                const newStatus = String(data.status);

                const selector = isVacancyToggle ? `[data-vacancy-id="${itemId}"]` : `[data-task-id="${itemId}"]`;
                document.querySelectorAll(selector).forEach((node) => {
                    const badge = node.querySelector('[data-role="status-badge"]');
                    const btn = node.querySelector('[data-role="toggle-button"]');
                    if (badge) {
                        badge.classList.remove('kiu-badge-open', 'kiu-badge-closed');
                        if (newStatus === 'done') {
                            badge.classList.add('kiu-badge-closed');
                            badge.textContent = 'Done';
                        } else {
                            badge.classList.add('kiu-badge-open');
                            badge.textContent = 'Pending';
                        }
                    }
                    if (btn) {
                        if (isVacancyToggle) {
                            btn.textContent = newStatus === 'done' ? 'Reopen' : 'Mark as Done';
                        } else {
                            btn.textContent = newStatus === 'done' ? 'Mark Pending' : 'Mark Done';
                        }
                    }
                });

                showToast(isVacancyToggle ? 'Vacancy status updated.' : 'Task status updated.');
            } catch (err) {
                showToast('Network error.');
            }
        });
    })();
</script>
</body>
</html>
