@if (session('success'))
    <div class="alert alert-success kiu-card anim-fade-up" role="alert" style="border: 1px solid rgba(22,163,74,.18) !important;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger kiu-card anim-fade-up" role="alert" style="border: 1px solid rgba(220,38,38,.18) !important;">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger kiu-card anim-fade-up" role="alert" style="border: 1px solid rgba(220,38,38,.18) !important;">
        <div class="fw-semibold mb-2">Please fix the errors below:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

