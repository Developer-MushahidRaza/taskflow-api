<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Get all tasks of logged-in user with search, filters and pagination
    public function index(Request $request)
    {
        $query = Task::where('user_id', $request->user()->id);

        // Search by title or description
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by due date
        if ($request->filled('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        $perPage = $request->per_page ?? 10;

        $tasks = $query->latest()->paginate($perPage);

        return response()->json([
            'status'  => true,
            'message' => 'Tasks fetched successfully',
            'tasks'   => $tasks,
        ], 200);
    }

    // Create new task for logged-in user
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,completed',
            'priority'    => 'nullable|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);

        $task = Task::create([
            'user_id'     => $request->user()->id,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status ?? 'pending',
            'priority'    => $request->priority ?? 'medium',
            'due_date'    => $request->due_date,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Task created successfully',
            'task'    => $task,
        ], 201);
    }

    // Get single task of logged-in user
    public function show(Request $request, $id)
    {
        $task = Task::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (! $task) {
            return response()->json([
                'status'  => false,
                'message' => 'Task not found',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Task fetched successfully',
            'task'    => $task,
        ], 200);
    }

    // Update task of logged-in user
    public function update(Request $request, $id)
    {
        $task = Task::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (! $task) {
            return response()->json([
                'status'  => false,
                'message' => 'Task not found',
            ], 404);
        }

        $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,completed',
            'priority'    => 'nullable|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);

        $task->update([
            'title'       => $request->title ?? $task->title,
            'description' => $request->description ?? $task->description,
            'status'      => $request->status ?? $task->status,
            'priority'    => $request->priority ?? $task->priority,
            'due_date'    => $request->due_date ?? $task->due_date,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Task updated successfully',
            'task'    => $task,
        ], 200);
    }

    // Delete task of logged-in user
    public function destroy(Request $request, $id)
    {
        $task = Task::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (! $task) {
            return response()->json([
                'status'  => false,
                'message' => 'Task not found',
            ], 404);
        }

        $task->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Task deleted successfully',
        ], 200);
    }
}
