@extends('layouts.app')

@section('title', $task->title)

@section('content')

    <div class="my-4">
        <a href="{{ route('tasks.index') }}" class="homeBtn">
            Go to Tasks List
        </a>
    </div>
    <p class="mb-3 text-justify text-xl">{{ $task->description }}</p>

    @if($task->long_description)
        <p class="text-lg text-justify">{{ $task->long_description }}</p>
    @endif
    <br>
    <i class="createdAt">Created at: {{ $task->created_at->diffForHumans() }}</i>
    <i class="updatedAt">Updated at: {{ $task->updated_at->diffForHumans() }}</i>


    <div class="my-5 flex gap-2">
        <a href="{{ route('tasks.edit', parameters: ['task' => $task->id]) }}">
            <button class="bg-blue-950 text-white font-semibold px-2 py-1 rounded">Edit</button>
        </a>
        <form method="POST" action="{{ route('tasks.destroy', ['task' => $task->id]) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="deleteTask">Delete</button>
        </form>
    </div>
@endsection