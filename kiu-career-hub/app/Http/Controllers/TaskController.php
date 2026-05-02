<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString(); // pending|done|''
        $q = $request->string('q')->toString();

        $tasksQuery = Task::query();

        if (in_array($status, ['pending', 'done'], true)) {
            $tasksQuery->where('status', $status);
        }

        if ($q !== '') {
            $tasksQuery->where(function ($query) use ($q) {
                $query
                    ->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $tasks = $tasksQuery
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('tasks.index', [
            'tasks' => $tasks,
            'status' => $status,
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('tasks.create', [
            'task' => new Task(['status' => 'pending']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'done'])],
        ]);

        $validated['status'] = $validated['status'] ?? 'pending';

        $task = Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', [
            'task' => $task,
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'status' => ['required', Rule::in(['pending', 'done'])],
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    public function toggleStatus(Task $task)
    {
        $task->update([
            'status' => $task->status === 'done' ? 'pending' : 'done',
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'id' => $task->id,
                'status' => $task->status,
                'deadline' => $task->deadline->format('Y-m-d'),
            ]);
        }

        return back()->with('success', 'Task status updated.');
    }
}

