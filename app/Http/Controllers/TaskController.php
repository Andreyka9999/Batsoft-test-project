<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends \Illuminate\Routing\Controller
{
    /**
     * Display a listing of the resource.
     */

    // All methods require authorization.

    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }

    //List of tasks for the current user
    public function index()
    {
        $user = auth()->user();
        $tasks = $user->tasks; 
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Form data validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
            'status' => 'required|string'
        ]);

        //Link a task to a user
        $request->user()->tasks()->create($validated);

        return redirect()->route('task.index')->with('success', 'Task created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

    //Displaying the task editing form
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
            'status' => 'required|string'
        ]);

        $task->update($validated);

        return redirect()->route('task.index')->with('success', 'Task updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('task.index')->with('success', 'Task deleted!');
    }
}
