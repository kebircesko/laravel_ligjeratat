<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Controller lidh kërkesën HTTP me përgatitjen e të dhënave dhe përgjigjen.
class IdeaController extends Controller
{
    // index përgatit listën që do të shfaqet në home.blade.php.
    public function index(Request $request)
    {
        // Lexojmë listën e këtij session; nëse mungon, përdorim dy idetë fillestare.
        $ideas = $request->session()->get('ideas', [['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']]);

        // compact e dërgon $ideas në view; HTML shkruhet në Blade, jo në controller.
        return view('home', compact('ideas'));
    }

    // create hap formën; nuk ruan ende asnjë të dhënë.
    public function create()
    {
        return view('ideas.create');
    }

    // store trajton formën POST; Request përmban inputin dhe session e kërkesës.
    public function store(Request $request)
    {
        // Marrim vetëm fushat që kalojnë validimin; nuk ruajmë gjithë inputin e kërkesës.
        $data = $this->validated($request);
        // Lexojmë listën e këtij session; nëse mungon, përdorim dy idetë fillestare.
        $ideas = $request->session()->get('ideas', [['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']]);
        // Shtojmë idenë e validuar në fund të listës.
        $ideas[] = $data;
        // Ruajmë listën në session të këtij shfletuesi; ajo nuk është e përbashkët për klasën.
        $request->session()->put('ideas', $ideas);

        // Redirect hap listën; status është mesazh flash për kërkesën pasuese.
        return redirect()->route('home')->with('status', 'Ideja u shtua!');
    }

    // Validimi bëhet në server edhe kur forma ka kufizime HTML. Kthen vetëm të dhënat e vlefshme.
    private function validated(Request $request): array
    {
        // Në rast gabimi Laravel kthen formën me mesazhe dhe inputin e vjetër për old().
        return $request->validate([
            // required e bën fushën të detyrueshme; string kontrollon tipin, min/max gjatësinë.
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'title.required' => 'Shkruaje titullin.',
            'title.min' => 'Titulli duhet t’i ketë së paku 5 shkronja.',
            'description.required' => 'Përshkruaje idenë.',
            'description.min' => 'Përshkrimi duhet t’i ketë së paku 10 shkronja.',
        ]);
    }
}
