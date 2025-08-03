@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">Edit the task</h1>

    <form method="POST" action="{{ route('task.update', $task) }}" class="space-y-6 bg-white p-8 rounded shadow">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">The name of the task</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}"
                   class="w-full border rounded px-3 py-2 @error('title') border-red-500 @enderror"
                   required autofocus>
            @error('title')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Deadline</label>
            <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}"
                   class="w-full border rounded px-3 py-2 @error('due_date') border-red-500 @enderror"
                   required>
            @error('due_date')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="block font-semibold mb-1">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2 @error('status') border-red-500 @enderror">
                <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Panding</option>
                <option value="done" {{ old('status', $task->status) === 'done' ? 'selected' : '' }}>Completed</option>
            </select>
            @error('status')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded font-semibold">
            Save
        </button>
        <a href="{{ route('task.index') }}" class="ml-4 text-gray-600 hover:underline">Back to the task list</a>
    </form>
</div>
@endsection
