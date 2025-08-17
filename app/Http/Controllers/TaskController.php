<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Contracts\View\View;

class TaskController extends Controller
{
    public function index(ViewFactory $view): View
    {
       $tasks = Task::all();
       return $view->make('tasks.index', ['tasks' => $tasks]);

    }

    public function create()
    {

    }

    public function delete()
    {

    }

    public function complete()
    {

    }
}
