<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Requests\TaskFormRequest;
use App\Models\Task;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\ResponseFactory;

class TasksController extends Controller
{
    public function index(ViewFactory $view): View
    {
       $tasks = Task::all();
       return $view->make('tasks.index', ['tasks' => $tasks]);

    }

    public function store(TaskFormRequest $request, ResponseFactory $response): RedirectResponse
    {
        $task = new Task();
        $task->title = $request->input('title');
        $task->save();
        return $response->redirectToRoute('tasks.index');
    }

    public function destroy(Task $task, ResponseFactory $response): RedirectResponse
    {
        $task->delete();
        return $response->redirectToRoute('tasks.index');
    }

    public function markAsCompleted(Task $task, ResponseFactory $response): RedirectResponse
    {
       $task->completed = true;
       $task->update();
       return $response->redirectToRoute('tasks.index');
    }

}
