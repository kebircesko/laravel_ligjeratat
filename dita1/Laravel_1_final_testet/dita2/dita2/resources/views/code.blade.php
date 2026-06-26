<h1>Emri: {{ $username }}</h1>
<p>Mosha: {{ $age }}</p>

<ul>
    @foreach($subject as $s)
        <li>{{ $s }}</li>
    @endforeach
</ul>