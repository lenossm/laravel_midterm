@extends('layouts.app')

@section('title', 'Career Office Tasks')

@section('content')
    <div class="kiu-card p-4 mb-3 anim-fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1 kiu-title">Career Office Tasks</h1>
                <div class="kiu-meta">Track internal work such as reviewing applications, contacting companies, and checking deadlines.</div>
            </div>

            <div class="d-flex gap-2">
                <a class="btn btn-kiu" href="{{ route('tasks.create') }}"><i class="bi bi-plus-circle me-1"></i> New task</a>
            </div>
        </div>

        <div class="row g-2 mt-3 align-items-center">
            <div class="col-12 col-lg-6">
                <form class="d-flex gap-2" method="GET" action="{{ route('tasks.index') }}">
                    @if(in_array($status, ['pending', 'done'], true))
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <div class="input-group kiu-input-group">
                        <input class="form-control" name="q" value="{{ $q }}" placeholder="Search by title or description...">
                    </div>
                    <button class="btn btn-kiu-soft" type="submit"><i class="bi bi-search me-1"></i> Search</button>
                </form>
            </div>

            <div class="col-12 col-lg-6 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a class="btn btn-kiu-ghost {{ $status === '' ? 'active' : '' }}" href="{{ route('tasks.index', array_filter(['q' => $q])) }}">All</a>
                <a class="btn btn-kiu-ghost {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('tasks.index', array_filter(['status' => 'pending', 'q' => $q])) }}">Pending</a>
                <a class="btn btn-kiu-ghost {{ $status === 'done' ? 'active' : '' }}" href="{{ route('tasks.index', array_filter(['status' => 'done', 'q' => $q])) }}">Done</a>
            </div>
        </div>
    </div>

    <div class="kiu-card anim-fade-up">
        <div class="table-responsive">
            <table class="table table-dashboard align-middle mb-0">
                <thead>
                <tr>
                    <th style="width: 44%;">Task</th>
                    <th style="width: 18%;">Deadline</th>
                    <th style="width: 16%;">Status</th>
                    <th class="text-end" style="width: 22%;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($tasks as $task)
                    <tr data-task-id="{{ $task->id }}">
                        <td>
                            <div class="fw-semibold kiu-clamp-1 table-dashboard-title">{{ $task->title }}</div>
                            <div class="small table-dashboard-muted kiu-clamp-1">{{ $task->description }}</div>
                        </td>
                        <td class="table-dashboard-cell">
                            <i class="bi bi-calendar2-week me-1"></i>{{ $task->deadline->format('Y-m-d') }}
                        </td>
                        <td>
                            <span class="kiu-badge {{ $task->status === 'done' ? 'kiu-badge-closed' : 'kiu-badge-open' }}" data-role="status-badge">
                                {{ $task->status === 'done' ? 'Done' : 'Pending' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                <form method="POST" action="{{ route('tasks.toggleStatus', $task) }}" class="js-toggle-task-status d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-kiu-status-toggle btn-kiu-sm" type="submit" data-role="toggle-button">
                                        {{ $task->status === 'done' ? 'Mark Pending' : 'Mark Done' }}
                                    </button>
                                </form>
                                <a class="btn btn-kiu-neutral btn-kiu-sm" href="{{ route('tasks.edit', $task) }}">Edit</a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-kiu-danger-outline btn-kiu-sm" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="fw-semibold">No tasks found</div>
                            <div class="text-white-75 mb-3">Add tasks to track career office work and deadlines.</div>
                            <a class="btn btn-kiu" href="{{ route('tasks.create') }}"><i class="bi bi-plus-circle me-1"></i> New task</a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($tasks->count() > 0)
        <div class="mt-3 anim-fade-up">
            {{ $tasks->withQueryString()->links('pagination::bootstrap-5') }}
            <div class="small text-white-65 mt-2">
                Page {{ $tasks->currentPage() }} of {{ max(1, $tasks->lastPage()) }}
                · Showing {{ $tasks->firstItem() ?? 0 }}–{{ $tasks->lastItem() ?? 0 }} of {{ $tasks->total() }}
            </div>
        </div>
    @endif
@endsection
