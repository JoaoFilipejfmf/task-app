<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->get();

        return view('home', ['tasks' => $tasks]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request

        $validated = $request->validate([

            'description' => 'required|string|max:255',

        ], [
            'message.required' => 'Descreva a tarefa, por favor!',
            'message.max' => 'As descrições das tarefas devem ter 255 caracteres no máximo.',
        ]);

        // Create the task (no user for now - we'll add auth later)

        auth()->user()->tasks()->create([
            'description' => $validated['description'],
        ]);

        // Redirect back to the feed

        return redirect('/')->with('success', 'Sua tarefa foi criada!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([

            'description' => 'required|string|max:255',

        ], [
            'description.required' => 'Descreva a tarefa, por favor!',
            'description.max' => 'As descrições das tarefas devem ter 255 caracteres no máximo.',
        ]);

        // Create the task (no user for now - we'll add auth later)

        $task->update($validated);

        // Redirect back to the feed

        return redirect('/')->with('success', 'Sua tarefa foi atualizada!');
    }

    public function toggleStatus(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        // Create the task (no user for now - we'll add auth later)

        $task->toggleConcluded();

        // Redirect back to the feed

        $status = $task->concluded ? 'concluída' : 'não concluída';
        return redirect('/')->with('success', "Sua tarefa foi marcada como {$status}!");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('update', $task);

        $task->delete();

        return redirect('/')->with('success', 'Sua tarefa foi apagada!');
    }
}
