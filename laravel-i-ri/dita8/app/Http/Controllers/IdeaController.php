<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

// Controller lidh kërkesën HTTP me përgatitjen e të dhënave dhe përgjigjen.
class IdeaController extends Controller
{
    // index përgatit listën që do të shfaqet në home.blade.php.
    public function index(Request $request)
    {
        // q vjen nga URL-ja (?q=robot); kontrollojmë tipin dhe gjatësinë para kërkimit.
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        // Eager loading shmang një pyetje shtesë për kategorinë e secilës kartë (N+1).
        $query = Idea::with('category');
        // Filtrin e zbatojmë vetëm kur është dhënë një kërkim jo bosh.
        if (filled($data['q'] ?? null)) {
            // LIKE kërkon brenda titullit; vlera lidhet si parametër. Shenja % lejon çdo tekst anash.
            $query->where('title', 'like', '%'.$data['q'].'%');
        }
        // paginate jep gjashtë rezultate; withQueryString mban q kur kalojmë te faqja tjetër.
        $ideas = $query->latest('id')->paginate(6)->withQueryString();

        // compact e dërgon $ideas në view; HTML shkruhet në Blade, jo në controller.
        return view('home', compact('ideas'));
    }

    // create hap formën; nuk ruan ende asnjë të dhënë.
    public function create()
    {
        return view('ideas.create', ['categories' => Category::orderBy('name')->get()]);
    }

    // store trajton formën POST; Request përmban inputin dhe session e kërkesës.
    public function store(Request $request)
    {
        // Marrim vetëm fushat që kalojnë validimin; nuk ruajmë gjithë inputin e kërkesës.
        $data = $this->validated($request);
        // Pronarin e marrim nga përdoruesi i kyçur; nuk i besojmë një user_id të dërguar nga forma.
        $data['user_id'] = $request->user()->id;
        // Krijojmë një rresht në databazë me fushat e lejuara nga modeli Idea.
        Idea::create($data);

        // Redirect hap listën; status është mesazh flash për kërkesën pasuese.
        return redirect()->route('home')->with('status', 'Ideja u shtua!');
    }

    // Route model binding gjen idenë nga {idea}; nëse ID-ja mungon, Laravel kthen 404.
    public function show(Idea $idea)
    {
        return view('ideas.show', compact('idea'));
    }

    // edit hap formën me vlerat ekzistuese; update e ruan ndryshimin.
    public function edit(Idea $idea)
    {
        // Kontrollojmë pronësinë në server; përdoruesi pa leje merr 403 edhe me URL direkte.
        Gate::authorize('manage', $idea);

        return view('ideas.edit', ['idea' => $idea, 'categories' => Category::orderBy('name')->get()]);
    }

    // Për ndryshimin përdorim të njëjtat rregulla validimi si për krijimin.
    public function update(Request $request, Idea $idea)
    {
        // Kontrollojmë pronësinë në server; përdoruesi pa leje merr 403 edhe me URL direkte.
        Gate::authorize('manage', $idea);
        $idea->update($this->validated($request));

        return redirect()->route('ideas.show', $idea)->with('status', 'Ideja u ndryshua!');
    }

    // destroy e fshin rreshtin nga databaza; kjo demo nuk përdor soft delete.
    public function destroy(Idea $idea)
    {
        // Kontrollojmë pronësinë në server; përdoruesi pa leje merr 403 edhe me URL direkte.
        Gate::authorize('manage', $idea);
        $idea->delete();

        return redirect()->route('home')->with('status', 'Ideja u fshi!');
    }

    // Validimi bëhet në server edhe kur forma ka kufizime HTML. Kthen vetëm të dhënat e vlefshme.
    private function validated(Request $request): array
    {
        // Në rast gabimi Laravel kthen formën me mesazhe dhe inputin e vjetër për old().
        return $request->validate([
            // required e bën fushën të detyrueshme; string kontrollon tipin, min/max gjatësinë.
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            // exists refuzon një ID që nuk gjendet në tabelën categories.
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ], [
            'title.required' => 'Shkruaje titullin.',
            'title.min' => 'Titulli duhet t’i ketë së paku 5 shkronja.',
            'description.required' => 'Përshkruaje idenë.',
            'description.min' => 'Përshkrimi duhet t’i ketë së paku 10 shkronja.',
        ]);
    }
}
