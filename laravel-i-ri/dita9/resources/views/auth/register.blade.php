{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')
@section('content')
<h1>Regjistrohu</h1>
<form class="card" method="POST" action="{{ route('register') }}">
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

<label for="name">Emri</label>
<input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
{{-- Emaili rikthehet me old pas gabimit; fjalëkalimi nuk plotësohet automatikisht. --}}
<label for="email">Emaili</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
<label for="password">Fjalëkalimi</label>
<input id="password" type="password" name="password" required autocomplete="new-password">
<label for="password_confirmation">Përsërite fjalëkalimin (së paku 12 karaktere)
</label>
{{-- Emri password_confirmation përdoret nga rregulli confirmed në server. --}}
<input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
<button>Vazhdo</button>
</form>
@endsection
