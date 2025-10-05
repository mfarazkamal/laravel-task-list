@extends('layouts.app')

@section('title', 'Task Lists')

@section('content')

    <nav class="bg-gray-300 py-2 px-4 uppercase text-blue-800 font-bold mb-2">
        <a href="{{ route('tasks.create') }}">
            <p class="cursor-pointer">Add Task</p>
        </a>
    </nav>

    @forelse($tasks as $task)
        <div class="mb-2">
            <a href="{{ route('tasks.show', ['task' => $task->id]) }}">{{ $task->title }}</a>
        </div>
    @empty
        <p>There are no tasks</p>
    @endforelse

    @if ($tasks->count())
        <nav>
            {{ $tasks->links() }}
        </nav>
    @endif
@endsection