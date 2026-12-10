<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return Task::with('categories')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pendente,em_andamento,concluida',
            'priority' => 'sometimes|in:baixa,media,alta',
            'due_date' => 'nullable|date',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $task = Task::create(collect($data)->except('category_ids')->all());
        $task->categories()->sync($data['category_ids'] ?? []);

        return response()->json($task->load('categories'), 201);
    }

    public function show(Task $task)
    {
        return $task->load('categories');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pendente,em_andamento,concluida',
            'priority' => 'sometimes|in:baixa,media,alta',
            'due_date' => 'nullable|date',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $task->update(collect($data)->except('category_ids')->all());

        if (array_key_exists('category_ids', $data)) {
            $task->categories()->sync($data['category_ids'] ?? []);
        }

        return $task->load('categories');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent();
    }
}