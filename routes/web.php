<?php

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    function () {
        return redirect()->route('tasks.index');
    }
);

// TASK LIST ROUTE
Route::get(
    '/tasks',
    function () {

        $tasks = Task::latest()->paginate(5);

        return
            view('index', [
                'tasks' => $tasks
            ]);
    }
)
    ->name('tasks.index');

// CREATE FORM
Route::view('tasks/create', 'create')->name('tasks.create');

// SINGLE TASK ROUTE
Route::get(
    '/tasks/{task}',
    function (Task $task) {

        return view('show', ['task' => $task]);

    }
)
    ->name('tasks.show');

// EDIT TASK
Route::get(
    '/tasks/{task}/edit',
    function (Task $task) {

        return view('edit', ['task' => $task]);

    }
)
    ->name('tasks.edit');

// CREATE TASK
Route::post('/tasks', function (TaskRequest $request) {

    $task = Task::create($request->validated());

    return redirect()->route('tasks.show', ['task' => $task->id])
        ->with('success', 'Successfully Created');
})->name('tasks.store');

// UPDATE TASK
Route::put('/tasks/{task}', function (Task $task, TaskRequest $request) {

    $task->update($request->validated());

    return redirect()->route('tasks.show', ['task' => $task->id])
        ->with('success', 'Successfully Updated');
})->name('tasks.update');


// DELETE TASK
Route::delete('/tasks/{task}', function(Task $task){
    $task->delete();

    return redirect()->route('tasks.index')->with('success', 'Task Deleted');
})->name('tasks.destroy');






Route::fallback(function () {
    return redirect()->route('tasks.index');
});



