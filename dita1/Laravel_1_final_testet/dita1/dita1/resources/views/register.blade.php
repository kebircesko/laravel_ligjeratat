@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <h2 class="text-center mb-4">Register</h2>

        <form method="POST" action="/register">
            @csrf

            <input type="text" name="name" class="form-control mb-3" placeholder="Emri">

            <input type="email" name="email" class="form-control mb-3" placeholder="Email">

            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-success w-100">Register</button>
        </form>

    </div>
</div>

@endsection