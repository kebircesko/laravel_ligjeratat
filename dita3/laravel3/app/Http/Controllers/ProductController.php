<?php
/* php artisan make:controller ProductController */
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $products = [
        ["id" => 1, "emri" => "Laptop", "cmimi" => 800, "foto" => "https://static-media.laptopoutlet.co.uk/magefan_blog/Lenovo-IdeaPad-320.jpg"],
        ["id" => 2, "emri" => "Telefon", "cmimi" => 500, "foto" => "https://www.telstra.com.au/content/dam/tcom/devices/mobile/mhdwhst-ip15/pink/landscape-front.png"]
    ];

    public function index(Request $request)
    {
        $products = $this->products;

        // SEARCH (thjesht)
        if ($request->search) {
            $products = array_filter($products, function ($p) use ($request) {
                return str_contains(strtolower($p['emri']), strtolower($request->search));
            });
        }

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = collect($this->products)->firstWhere('id', $id);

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
        return "Produkti u shtua (demo): " . $request->emri;
    }

    public function edit($id)
    {
        $product = collect($this->products)->firstWhere('id', $id);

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