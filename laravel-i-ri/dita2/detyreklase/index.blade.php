@extends('layouts.app')

@section('content')
    <h1>Pikët e nxënësve</h1>

    <x-detyreklase::student-list :students="$students" />
@endsection
