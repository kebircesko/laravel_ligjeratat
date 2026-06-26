@extends('blog.master')
@section('title','Show Page')
@section('content')
    <h1>Show Page</h1>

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
