@extends('todos.master')
@section('title','Home Page')
@section('content')
    <h1>Home Page</h1>
    <div class="container my-4">
       

        @if(count($todos))
            <table class="table table-bordered">
                <tr>
                    <td>Nr.</td>
                    <td>Title</td>
                    <td>Status</td>
                    <th>Edit</th>
                </tr>
                @php
                    $i = 1;
                @endphp
                @foreach ($todos as $todo)
                <tr>
                    <td>{{ $todo ->id }}</td>
                    <td>{{ $todo->title }}</td>
                    {{-- <td>{{ $todo->completed }}</td> --}}
                    <td>
                        @if($todo->completed)
                            <span class="badge badge-sm bg-success">Completed</span>
                        @else   
                            <span class="badge badge-sm bg-info">Open</span>
                        @endif
                    </td>
                    <td>
                        {{-- Preview --}}
                        <a href="{{ route('todos.show', $todo->id) }}" class="btn btn-sm btn-primary">Preview</a>

                        {{-- EDIT --}}
                        <a href="{{ route('todos.edit',$todo->id) }}" class="btn btn-sm btn-primary">Edit</a>           

                        {{-- DELETE --}}
                        {{-- <form action="{{ route('todos.destroy', ['todo' => $todo->id]) }}" method="POST" onsubmit="return confirm('A jeni i sigurt!')" class="d-inline">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form> --}}
                    </td>
                </tr>
                @endforeach
            </table>
            {{-- {{ $todos->links() }} --}}
        @else
            <div class="alert alert-info">
                Todo list eshte e zbrazet!
            </div>
        @endif
    </div>
@endsection