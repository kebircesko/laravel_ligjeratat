@extends('todos.master')
@section('title','Show Page')
@section('content')
    <h1>Show Page</h1>
    <div class="container my-4">
        <table class="table table-bordered">
            <tr>
                <td>ID</td>
                <td>Title</td>
                <td>Description</td>
                <td>Status</td>

            </tr>
            <tr>
                <td>{{ $todo ->id }}</td>
                <td>{{ $todo->title }}</td>
                <td>{{ $todo->description }}</td>
                <td>
                    @if($todo->completed)
                        <span class="badge badge-sm bg-success">Completed</span>
                    @else
                        <span class="badge badge-sm bg-info">Open</span>
                    @endif
                </td>
            </tr>
        </table>
    </div> 
@endsection