<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MovieController extends Controller
{
    // Hap faqen kryesore — merr filmat me kategori dhe i dërgon tek view
    public function index()
    {
        return $this->movies();
    }

    public function search(Request $request)
    {
        // Kontrollon që fusha 'movie' të jetë plotësuar dhe të ketë min. 2 karaktere
        $validated = $request->validate([
            'movie' => ['required', 'string', 'min:2', 'max:150'],
        ]);

        return $this->movies($validated['movie']);
    }

    private function movies(?string $title = null)
    {
        $key = config('services.omdb.key');
        $usingGhibli = blank($key);
        $categories = [];
        $data = null;
        $apiError = null;

        try {
            if ($usingGhibli) {
                [$categories, $data] = $this->ghibliMovies($title);
            } else {
                if ($title !== null) {
                    // OMDb kërkon një titull të saktë me parametrin 't'.
                    $data = $this->omdb($key, ['t' => $title]);
                }

                $categories = $this->getRandomMoviesByCategory($key);
            }
        } catch (ConnectionException|RequestException) {
            $apiError = 'The movie service is unavailable. Try again in a moment.';
        }

        // Lista e të gjithë zhanreve (për butonat e filtrit)
        $genres = array_keys($categories);

        // Nëse është zgjedhur një zhanër (?genre=Action), shfaqet vetëm ai
        $genre = request()->query('genre');
        if ($genre && isset($categories[$genre])) {
            $categories = [$genre => $categories[$genre]];
        }

        return view('movies', compact('data', 'categories', 'genres', 'genre', 'title', 'usingGhibli', 'apiError'));
    }

    private function ghibliMovies(?string $title): array
    {
        // Kjo API jep një katalog të vogël pa çelës. Kërkimi bëhet në listën JSON.
        $films = Http::acceptJson()->timeout(5)
            ->get('https://ghibliapi.dev/films')->throw()->json();

        // Ghibli API nuk ka zhanër, prandaj ua caktojmë vetë
        $genreMap = [
            'Castle in the Sky' => 'Adventure', 'Porco Rosso' => 'Adventure',
            'Grave of the Fireflies' => 'Drama', 'Only Yesterday' => 'Drama',
            'Whisper of the Heart' => 'Drama', 'From Up on Poppy Hill' => 'Drama',
            'The Wind Rises' => 'Drama', 'The Tale of the Princess Kaguya' => 'Drama',
            'When Marnie Was There' => 'Drama', 'The Red Turtle' => 'Drama',
            'Pom Poko' => 'Comedy', 'My Neighbors the Yamadas' => 'Comedy',
            'My Neighbor Totoro' => 'Family', "Kiki's Delivery Service" => 'Family',
            'Ponyo' => 'Family', 'Arrietty' => 'Family',
        ];

        $movies = collect($films)->map(fn (array $film) => [
            'Genre' => $genreMap[$film['title']] ?? 'Fantasy',
            'Title' => $film['title'],
            'Year' => $film['release_date'],
            'Director' => $film['director'],
            'Plot' => $film['description'],
            'Poster' => $film['image'] ?? null,
        ]);

        $data = null;
        if ($title !== null) {
            $data = $movies->first(fn (array $movie) => str_contains(
                mb_strtolower($movie['Title']),
                mb_strtolower($title),
            )) ?? ['Response' => 'False'];
        }

        // Grupimi i filmave sipas zhanrit
        $categories = $movies->groupBy('Genre')->map->values()->toArray();
        ksort($categories);

        return [$categories, $data];
    }

    private function omdb(string $key, array $query): array
    {
        return Http::acceptJson()->timeout(5)
            ->get('https://www.omdbapi.com/', ['apikey' => $key] + $query)
            ->throw()->json();
    }

    // Merr deri në dy filma për secilën kategori me kërkimin 's' të OMDb.
    private function getRandomMoviesByCategory(string $key): array
    {
        // Çdo kategori ka disa terma kërkimi — zgjedhet random njëri
        $categoryTerms = [
            'Action'    => ['avengers', 'john wick', 'die hard', 'batman'],
            'Comedy'    => ['hangover', 'superbad', 'step brothers', 'anchorman'],
            'Drama'     => ['godfather', 'shawshank', 'forrest gump', 'titanic'],
            'Horror'    => ['conjuring', 'halloween', 'sinister', 'hereditary']
        ];

        $result = [];

        foreach ($categoryTerms as $category => $terms) {
            //Zgjedh index random nga array.
            $term = $terms[array_rand($terms)];

            // Nëse dështon një kategori, vazhdojmë me të tjerat
            try {
                $data = $this->omdb($key, [
                    's'      => $term,
                    'type'   => 'movie',
                ]);
            } catch (ConnectionException|RequestException) {
                continue;
            }

            //  a ka filma?
            if (!empty($data['Search'])) {
                $movies = $data['Search'];
                shuffle($movies);                          // i përziejmë rastësisht
                $result[$category] = array_slice($movies, 0, 2); // marrim 2 filma
            }
        }

        return $result;
    }
}
