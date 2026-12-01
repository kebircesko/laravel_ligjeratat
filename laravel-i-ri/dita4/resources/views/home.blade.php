{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')
@section('content')
<h1>Idetë e klasës</h1>
<a class="button" href="{{ route('ideas.create') }}">Propozo një ide</a>
{{-- Përsërisim kartën për çdo ide; @empty trajton rastin kur lista nuk ka rezultate. --}}
@forelse ($ideas as $idea)
<article>
{{-- Deri në ditën 4, ideja është array dhe lexohet me çelësa. Dy kllapat kaçurrela e escape-ojnë tekstin për HTML. --}}
<h2>{{ $idea['title'] }}</h2>
<p>{{ $idea['description'] }}</p>
</article>
@empty <p>Ende asnjë ide. Bëhu i pari!</p> @endforelse

@endsection
