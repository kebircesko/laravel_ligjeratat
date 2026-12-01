{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')

@section('content')
    <h1>Ide e re</h1>
    <form class="card" method="POST" action="{{ route('ideas.store') }}">
        {{-- Përfshijmë formën e përbashkët, bashkë me CSRF, që të mos i dyfishojmë fushat. --}}
        @include('ideas._form')
    </form>
@endsection
