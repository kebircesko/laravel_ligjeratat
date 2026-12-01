{{-- Përdorim layout-in e përbashkët; section content plotëson vendin e shënuar me yield. --}}
@extends('layouts.app')
@section('content')
{{-- Dita 1: ndrysho titullin ose paragrafin, ruaje skedarin dhe rifresko shfletuesin. --}}
<h1>Idetë e klasës</h1>
<p>Mirë se erdhe në projektin tonë të parë Laravel!</p>
@endsection
