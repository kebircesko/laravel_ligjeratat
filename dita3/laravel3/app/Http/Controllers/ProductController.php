<?php
/* php artisan make:controller ProductController */
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $products = [
        ["id" => 1, "emri" => "Laptop", "cmimi" => 800, 
        "foto" => "https://static-media.laptopoutlet.co.uk/magefan_blog/Lenovo-IdeaPad-320.jpg"],
        ["id" => 2, "emri" => "Telefon", "cmimi" => 500, 
        "foto" => "https://www.telstra.com.au/content/dam/tcom/devices/mobile/mhdwhst-ip15/pink/landscape-front.png"]
    ];

    public function index(Request $request)
    {
        $products = session('products', $this->products);

        // SEARCH (thjesht)
        if ($request->search) {
            $products = array_filter($products, function ($p) use ($request) {
                return str_contains(strtolower($p['emri']), strtolower($request->search));
            });
        }

        if ($request->filled('min_price')) {
            $products = array_filter($products, fn ($product) => $product['cmimi'] >= $request->min_price);
        }

        if ($request->filled('max_price')) {
            $products = array_filter($products, fn ($product) => $product['cmimi'] <= $request->max_price);
        }

        return view('products.index', compact('products'));
    }
//kjo funksion tregon produktin e zgjedhur nga lista e produkteve duke përdorur ID-në e tij. 
//Ajo merr ID-në si parametër dhe kërkon produktin përkatës në sesion ose në listën e produkteve të paracaktuara. 
//Nëse produkti nuk gjendet, kthen një mesazh gabimi. 
//Nëse gjendet, kthen pamjen 'products.show' me të dhënat e produktit.
    public function show($id)
    {
        $product = collect(session('products', $this->products))->firstWhere('id', $id);

        if (!$product) {
            return "Produkti nuk u gjet";
        }

        return view('products.show', compact('product'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $product = $request->validate([
            'emri' => 'required|string|max:255',
            'cmimi' => 'required|numeric|min:0',
            'foto' => 'nullable|url:http,https',
        ]);

        // Produktet ruhen përkohësisht në sesion, pa databazë.
        $products = session('products', $this->products);
        $product['id'] = max(array_column($products, 'id')) + 1;
        $products[] = $product;
        session(['products' => $products]);

        return redirect()->route('products.index')->with('success', 'Produkti u shtua.');
    }

    public function edit($id)
    {
        $product = collect(session('products', $this->products))->firstWhere('id', $id);

        if (!$product) {
            return "Produkti nuk u gjet";
        }

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        return "Produkti $id u update (demo)";
    }

    public function destroy($id)
    {
        return "Produkti $id u fshi (demo)";
    }
}
