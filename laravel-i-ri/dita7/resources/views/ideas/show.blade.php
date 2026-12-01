{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')

@section('content')
    <article>
        <h1>{{ $idea->title }}</h1>
        <p>{{ $idea->description }}</p>
    </article>
        <a class="button" href="{{ route('ideas.edit', $idea) }}">Ndrysho</a>
        <form method="POST" action="{{ route('ideas.destroy', $idea) }}">
            @csrf
            {{-- Kjo formë kryen fshirje; nuk përdorim një link GET për të ndryshuar databazën. --}}
            @method('DELETE')
            <button>Fshi idenë</button>
        </form>

    <a href="{{ route('home') }}">Kthehu te idetë</a>
@endsection
