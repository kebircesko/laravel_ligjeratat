{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')
{{-- name vjen nga parametri i URL-së; Blade e shfaq si tekst të sigurt për HTML. --}}
@section('content')
<h1>Përshëndetje, {{ $name }}!</h1>
@endsection
