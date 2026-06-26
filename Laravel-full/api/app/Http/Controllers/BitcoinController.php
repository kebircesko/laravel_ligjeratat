<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BitcoinController extends Controller
{
    public function getPrice()
    {
        $response = Http::get('https://api.coingecko.com/api/v3/simple/price', [
            'ids' => 'bitcoin',
            'vs_currencies' => 'usd'
        ]);
    
            $price = $response->json()['bitcoin']['usd'];
    
        return view('bitcoin', ['price' => $price]);
    }
}
