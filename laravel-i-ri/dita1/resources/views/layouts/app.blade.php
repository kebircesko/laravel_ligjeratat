{{-- Layout-i mban strukturën e përbashkët të faqeve: navigimin, përmbajtjen dhe fundin. --}}
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IdeHub</title>
    {{-- asset krijon URL-në e CSS nga public/style.css; këtu nuk përdorim Vite. --}}
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <header>
        {{-- route krijon URL nga emri i rrugës, që të mos e shkruajmë adresën me dorë. --}}
        <a href="{{ route('home') }}">IdeHub · Ide për shkollën</a>
        <nav>
            <a href="{{ route('about') }}">Rreth nesh</a>
            <a href="{{ route('klasa') }}">Klasa</a>
        </nav>
    </header>
    <main>
        {{-- Mesazhi flash shfaqet pas një veprimi si ruajtja dhe përdoret në kërkesën pasuese. --}}
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        {{-- Këtu futet section content e faqes që e përdor këtë layout. --}}
        @yield('content')
    </main>
    <footer>Ndërtojmë diçka të dobishme, një hap çdo ditë.</footer>
</body>
</html>
