@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">My tasks</h1>
        <a href="{{ route('task.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
            + New task
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg divide-y">
        @forelse($tasks as $task)
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <div class="font-semibold text-lg">{{ $task->title }}</div>
                    <div class="text-gray-500 text-sm">
                        Deadline: {{ \Illuminate\Support\Carbon::parse($task->due_date)->format('d.m.Y') }}
                        | Status: 
                        @if($task->status === 'done')
                            <span class="text-green-600">Completed</span>
                        @else
                            <span class="text-yellow-600">Panding</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('task.edit', $task) }}"
                       class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</a>
                    <form action="{{ route('task.destroy', $task) }}" method="POST"
                          onsubmit="return confirm('Delete the task?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-gray-400">
                There is no tasks
            </div>
        @endforelse
    </div>
</div>
@endsection
