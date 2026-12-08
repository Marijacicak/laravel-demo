<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index()
    {
        // Get rows per page from URL query param, cast to int, validate it's one of the allowed values, default to 3
        $perPage = in_array((int) request('perPage'), [3, 5, 10]) ? (int) request('perPage') : 3;

        // method chaining (with ->)
        // Get all tasks for the authenticated user
        $tasks = auth()->user()->tasks()
            // Sort tasks by newest first (most recently created at top)
            ->orderBy('created_at', 'desc')
            // Paginate results with the user-selected rows per page
            ->paginate($perPage)
            // Append perPage to pagination links so it's preserved when clicking page numbers
            // request() – accesses the current HTTP request.
            // query() – retrieves query parameters from the URL.
            // appends() – adds those parameters to pagination links.
            ->appends(request()->query());

        // Render the Tasks/Index Vue component and pass the paginated tasks data and perPage value
        return Inertia::render('Tasks/Index', ['tasks' => $tasks, 'perPage' => $perPage]);
    }

    public function store(StoreTaskRequest $request)
    {
        // Create a new task for the authenticated user using validated form data
        auth()->user()->tasks()->create($request->validated());

        // Redirect to the tasks index page (defaults to page 1 for new tasks)
        return redirect()->route('tasks.index');
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        // Check if the authenticated user is authorized to update this task
        $this->authorize('update', $task);

        // Update the task with validated form data (title, description, completed status)
        $task->update($request->validated());

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index');
    }

    public function bulkDelete()
    {
        $ids = request()->validate(['ids' => 'required|array|min:1'])['ids'];

        auth()->user()->tasks()->whereIn('id', $ids)->delete();

        return redirect()->route('tasks.index');
    }

    public function bulkComplete()
    {
        $ids = request()->validate(['ids' => 'required|array|min:1'])['ids'];

        auth()->user()->tasks()->whereIn('id', $ids)->update(['completed' => true]);

        return redirect()->route('tasks.index');
    }
}
