{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')
@section('content')
<h1>Idetë e klasës</h1>
<a class="button" href="{{ route('ideas.create') }}">Propozo një ide</a>
{{-- Kërkimi përdor GET: q mbetet në URL dhe nuk ndryshon të dhëna. --}}
<form method="GET" action="{{ route('home') }}">
<label for="q">Kërko sipas titullit</label>
<input id="q" name="q" value="{{ request('q') }}" maxlength="100">
<button>Kërko</button>
<a href="{{ route('home') }}">Pastro</a>
</form>
{{-- Përsërisim kartën për çdo ide; @empty trajton rastin kur lista nuk ka rezultate. --}}
@forelse ($ideas as $idea)
<article>
{{-- Nga dita 5, ideja është objekt Eloquent dhe fushat lexohen me -> Dy kllapat kaçurrela e escape-ojnë tekstin për HTML. --}}
<h2>
<a href="{{ route('ideas.show', $idea) }}">{{ $idea->title }}</a>
</h2>
<p>{{ $idea->description }}</p>
{{-- Relacioni category na lejon ta lexojmë emrin e kategorisë së idesë. --}}
<small>Kategoria: {{ $idea->category->name }}</small>
</article>
@empty <p>Ende asnjë ide. Bëhu i pari!</p> @endforelse

{{-- Lidhjet e faqeve gjenerohen nga paginator; controller ruan edhe parametrin q. --}}
{{ $ideas->links() }}
@endsection
