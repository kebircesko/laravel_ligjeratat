@extends('blog.master')
@section('title','Blog Page')
@section('content')
    <h1>Blog Page</h1>
    <p>Blog Page description</p>
    <div class="container my-8">
        {{-- @if($errors->any)
            @foreach($errors->all as $error)
                <p>{{ $error}}</p>
            @endforeach
        @endif --}}
        <form action="{{ route('store') }}" method="POST">
            @csrf
            <input type="text" name="title" value="" class="form-control">
            <br>
            <input type="text" name="post" value="" class="form-control">
            <button type="submit" class="btn btn-sm btn-primary">Create</button>
        </form>
    </div>
@endsection
