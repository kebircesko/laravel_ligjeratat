{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')

@section('content')
    <h1>Ndrysho idenë</h1>
    <form class="card" method="POST" action="{{ route('ideas.update', $idea) }}">
        {{-- Forma HTML dërgon POST; kjo direktivë i tregon Laravel-it ta trajtojë si PUT për ndryshim. --}}
        @method('PUT')
        @include('ideas._form')
    </form>
@endsection
