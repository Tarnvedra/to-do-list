@extends('layouts.layout')

@section('title', 'MLP Task List')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <form action="{{ route('tasks.create') }}" id="create-form" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <input type="text" name="title" id="title" class="form-control" placeholder="Insert task name">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Add Task</button>
                    </div>
                </form>
            </div>

            <div class="col-md-8">
                <table class="table table-bordered table-striped" id="task-table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Task</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td @if($task->completed) style="text-decoration: line-through" @endif>
                                {{ $task->title }}
                            </td>
                            <td>
                                @if(!$task->completed)
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('tasks.update', ['task' => $task]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-success" type="submit">✅</button>
                                        </form>
                                        <form action="{{ route('tasks.delete', ['task' => $task]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">❌</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
