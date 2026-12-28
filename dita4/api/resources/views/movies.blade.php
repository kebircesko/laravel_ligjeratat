<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Search</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
        }

        h1 {
            text-align: center;
            font-size: 2.2rem;
            color: #f5c518;
            margin-bottom: 2rem;
            letter-spacing: 1px;
        }

        /* --- Form --- */
        form {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        form input {
            flex: 1;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 2px solid #333;
            background: #1c1c2e;
            color: #fff;
            font-size: 1rem;
        }

        form input:focus {
            outline: none;
            border-color: #f5c518;
        }

        form button {
            padding: 0.75rem 1.5rem;
            background: #f5c518;
            color: #000;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        form button:hover {
            background: #e6b800;
        }

        /* --- Error --- */
        .error {
            background: #3a1a1a;
            border-left: 4px solid #e74c3c;
            color: #e74c3c;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
        }

        /* --- Not found --- */
        .not-found {
            text-align: center;
            padding: 2rem;
            color: #888;
            font-size: 1.1rem;
        }

        /* --- Movie card --- */
        .movie-card {
            display: flex;
            gap: 2rem;
            background: #1c1c2e;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 1.5rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        }

        .movie-card img {
            width: 200px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .poster-placeholder {
            background: #2a2a3e;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            flex-shrink: 0;
        }

        .poster-large {
            width: 200px;
            min-height: 300px;
            padding: 1rem;
        }

        .movie-info {
            padding: 1.5rem 1.5rem 1.5rem 0;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .movie-info h2 {
            font-size: 1.6rem;
            color: #fff;
        }

        .badge {
            display: inline-block;
            background: #f5c518;
            color: #000;
            font-weight: bold;
            font-size: 0.85rem;
            padding: 0.25rem 0.65rem;
            border-radius: 20px;
        }

        .movie-info .row {
            font-size: 0.92rem;
            color: #bbb;
            line-height: 1.5;
        }

        .movie-info .row strong {
            color: #f5c518;
        }

        /* --- Category Section --- */
        .category-section {
            margin-top: 3.5rem;
        }

        .category-section > h2 {
            font-size: 1.5rem;
            color: #f5c518;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #2a2a3e;
            padding-bottom: 0.6rem;
        }

        .genre-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .genre-tabs a {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            background: #1c1c2e;
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .genre-tabs a.active,
        .genre-tabs a:hover {
            background: #f5c518;
            color: #000;
        }

        .cat-title {
            font-size: 1rem;
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
            margin-top: 1.5rem;
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
        }

        .mini-card {
            background: #1c1c2e;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            gap: 0.85rem;
            padding: 0.75rem;
            transition: transform 0.18s, box-shadow 0.18s;
            cursor: default;
        }

        .mini-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.5);
        }

        .mini-card img {
            width: 56px;
            height: 84px;
            object-fit: cover;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .no-poster {
            width: 56px;
            height: 84px;
            border-radius: 6px;
            background: #2a2a3e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .mini-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0.3rem;
            overflow: hidden;
        }

        .mini-info h3 {
            font-size: 0.9rem;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mini-info span {
            font-size: 0.8rem;
            color: #888;
        }

        @media (max-width: 560px) {
            .movie-card {
                flex-direction: column;
            }
            .movie-card img {
                width: 100%;
                max-height: 300px;
            }
            .poster-large {
                width: 100%;
                min-height: 220px;
            }
            .movie-info {
                padding: 1rem;
            }
            .movies-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>🎬 Movie Search</h1>

    @if ($usingGhibli)
        <p>Try a Studio Ghibli title, like Spirited Away.</p>
    @endif

    @if ($apiError)
        <div class="error" role="alert">{{ $apiError }}</div>
    @endif

    @if ($errors->any())
        <div class="error">⚠️ {{ $errors->first() }}</div>
    @endif

    <form action="/movies/search" method="GET">
        {{-- Cursor vendoset automatikisht në input. --}}
        <input type="text" name="movie" value="{{ $title }}" placeholder="Enter a movie title..." autofocus>
        <button type="submit">Search</button>
    </form>

    @isset($data)

        @if(isset($data['Response']) && $data['Response'] == 'False')
            <div class="not-found">🎥 Movie not found. Try a different title.</div>
        @else
            <div class="movie-card">
                @if(!empty($data['Poster']) && $data['Poster'] !== 'N/A')
                    <img src="{{ $data['Poster'] }}" alt="{{ $data['Title'] }} poster">
                @else
                    <div class="poster-placeholder poster-large">No poster available</div>
                @endif
                <div class="movie-info">
                    <h2>{{ $data['Title'] }}</h2>

                    @isset($data['imdbRating'])
                        <div><span class="badge">{{ $data['imdbRating'] }}</span></div>
                    @endisset

                    <div class="row"><strong>Year:</strong> {{ $data['Year'] }}</div>
                    @isset($data['Genre'])
                        <div class="row"><strong>Genre:</strong> {{ $data['Genre'] }}</div>
                    @endisset
                    <div class="row"><strong>Director:</strong> {{ $data['Director'] }}</div>
                    @isset($data['Actors'])
                        <div class="row"><strong>Actors:</strong> {{ $data['Actors'] }}</div>
                    @endisset
                    <div class="row"><strong>Plot:</strong> {{ $data['Plot'] }}</div>
                </div>
            </div>
        @endif

    @endisset

    {{-- Browse by Category --}}
    @if(!empty($categories))
        <div class="category-section">
            <h2>🎭 Browse by Category</h2>

            {{-- Filtri sipas zhanrit --}}
            <div class="genre-tabs">
                <a href="/movies" class="{{ $genre ? '' : 'active' }}">All</a>
                @foreach($genres as $g)
                    <a href="/movies?genre={{ urlencode($g) }}" class="{{ $genre === $g ? 'active' : '' }}">{{ $g }}</a>
                @endforeach
            </div>

            @foreach($categories as $category => $movies)
                <p class="cat-title">{{ $category }}</p>
                <div class="movies-grid">
                    @foreach($movies as $movie)
                        <div class="mini-card">
                            @if(!empty($movie['Poster']) && $movie['Poster'] !== 'N/A')
                                <img src="{{ $movie['Poster'] }}" alt="{{ $movie['Title'] }} poster">
                            @else
                                <div class="no-poster">?</div>
                            @endif
                            <div class="mini-info">
                                <h3>{{ $movie['Title'] }}</h3>
                                <span>{{ $movie['Year'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif

</div>

</body>
</html>
