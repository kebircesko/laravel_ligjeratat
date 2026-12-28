<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="/" class="logo">Laravel</a>

    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="menu-icon" aria-label="Hap menune">
        <span></span>
        <span></span>
        <span></span>
    </label>

    <ul class="nav-links">
        <li><a href="/">Ballina</a></li>
        <li><a href="/students">Student</a></li>
        <li><a href="/about">About</a></li>
        <li><a href="/contact">Contact</a></li>
    </ul>
</nav>

<h1>Lista e Studenteve</h1>
<div class="container">
@foreach($students as $key => $student)
<div class="card">
    <img class="img" src="{{ $student['foto'] }}" alt="student">
    <div class="info">
        <p>#{{ $key + 1 }}</p>
        <span class="name">{{ $student['emri'] }}</span>
        <p>Mosha: {{ $student['mosha'] }} vjeç</p>
        @if($student['mosha'] >= 21)
            <p style="color:green;">Adult</p>
        @else
            <p style="color:orange;">Young</p>
        @endif
    </div>
</div>
@endforeach
</div>
</body>
</html>