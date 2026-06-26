<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MovieController extends Controller
{
    // Hap faqen kryesore — merr filmat me kategori dhe i dërgon tek view
    public function index()
    {
        $categories = $this->getRandomMoviesByCategory();
        return view('movies', compact('categories'));
    }

    public function search(Request $request)
    {
        // Kontrollon që fusha 'movie' të jetë plotësuar dhe të ketë min. 2 karaktere
        $request->validate([
            'movie' => 'required|min:2'
        ]);

        $movie = $request->movie;

        // Dërgon kërkesë tek OMDB API duke kërkuar film me emër të saktë ('t' = title)
        $response = Http::withoutVerifying()->get('https://www.omdbapi.com/',  [
            'apikey' => env('OMDB_API_KEY'),
            // Kërkon një film specifik.
            't'      => $movie,
        ]);

        $data = $response->json();

        // Merr filmat me kategori për t'i shfaqur poshtë rezultatit
        $categories = $this->getRandomMoviesByCategory();

        return view('movies', compact('data', 'categories'));
    }
    // nuk është route
    // user nuk duhet me e thirr direkt
    // Kthen 10 filma random (2 për secilën kategori) duke përdorur OMDB search
    private function getRandomMoviesByCategory(): array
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

            // $response = Http::get('https://www.omdbapi.com/', [
            // 's' = search (kthen listë filmash), ndryshe nga 't' që kërkon film të saktë
            $response = Http::withoutVerifying()->get('https://www.omdbapi.com/', [ //për ushtrime lokale, pa SSL, pa verifikim të certifikatës
                'apikey' => env('OMDB_API_KEY'),
                's'      => $term,
                // Kërkon vetëm filma, jo seriale apo dokumentarë.
                'type'   => 'movie',
            ]);

            $data = $response->json();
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