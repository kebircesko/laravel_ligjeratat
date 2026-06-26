@extends('blog.master')
@section('title','Home Page')
@section('content')
    <h1>Home Page</h1>
    <p>Home Page description</p>

    <div class="container my-4">
        @if(count($blogs))
            <table class="table table-bordered">
                <tr>
                    <td>Nr.</td>
                    <td>Title</td>
                    <td>Post</td>
                    <td>Edit</td>
                </tr>
                @foreach ($blogs as $blog)
                <tr>
                    <td>{{ $blog->id }}</td>
                    <td>{{ $blog->title }}</td>
                    <td>{{ $blog->post }}</td>
                    <td>{{ $blog->edit }}</td>
                    <td>
                        <a href="{{ route('blog.show', ['blog' => $blog->id]) }}" class="btn btn-sm btn-primary">Preview</a>
                        
                        {{-- EDIT --}}
                        {{-- <a href="{{ route('todos.edit', ['todo' => $todo->id]) }}" class="btn btn-sm btn-primary">Edit</a> --}}
                        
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
        @else
            <div class="alert alert-info">
                Blog list eshte e zbrazet!
            </div>
        @endif
    </div>

    @include('blog.includes.sidebar')
@endsection
