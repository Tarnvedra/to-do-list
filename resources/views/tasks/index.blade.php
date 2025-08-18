@extends('layouts.layout')

@section('title', 'MLP Task List')

@section('content')

    <div class="row">
        <div class="col-sm-4">

            <form action="{{ route('tasks.create') }}" id="create-form" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="title" id="title">
                    <button type="submit" class="btn btn-primary">Add Task</button>
                </div>
            </form>
        </div>
        <div class=" col-sm-8">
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
                        @if($task->completed)
                            <td style="text-decoration: line-through">{{ $task->title }}</td>
                        @else
                            <td> {{ $task->title }}</td>
                        @endif
                        <td>
                            @if(!$task->completed)
                                <div class="d-flex gap-2">
                                <form action="{{ route('tasks.update', ['task' => $task]) }}" id="update-form" method="POST" >
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-success" type="submit">
                                        ✅
                                    </button>
                                </form>

                                <form action="{{ route('tasks.delete', ['task' => $task]) }}" id="delete-form" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn  btn-sm btn-outline-danger" type="submit">
                                        ❌
                                    </button>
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
@endsection
