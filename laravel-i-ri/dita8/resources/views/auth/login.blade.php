{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')
@section('content')
<h1>Kyçu</h1>
<form class="card" method="POST" action="{{ route('login') }}">
{{-- Çdo formë POST e këtij aplikacioni përfshin tokenin CSRF. --}}
@csrf

{{-- Shfaqim gabimet e validimit ose kredencialeve të pasakta. --}}
@if ($errors->any())
<ul class="error" role="alert">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif

{{-- Emaili rikthehet me old pas gabimit; fjalëkalimi nuk plotësohet automatikisht. --}}
<label for="email">Emaili</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
<label for="password">Fjalëkalimi</label>
<input id="password" type="password" name="password" required autocomplete="current-password">
<button>Vazhdo</button>
</form>
@endsection
