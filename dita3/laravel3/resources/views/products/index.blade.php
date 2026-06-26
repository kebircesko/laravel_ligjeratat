<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista e Produkteve</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .product-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
        }
        .product-card h3 {
            margin: 15px 0 10px;
            color: #333;
        }
        .product-card .price {
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
        }
        .product-card .actions {
            margin-top: 15px;
        }
        .product-card .actions a {
            display: inline-block;
            margin-right: 10px;
            padding: 5px 10px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .product-card .actions a:hover {
            background: #2980b9;
        }
        .btn-create {
            display: inline-block;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .btn-create:hover {
            background: #229954;
        }
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .filter-section form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .filter-section input[type="text"],
        .filter-section input[type="number"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .filter-section input[type="text"] {
            flex: 1;
            min-width: 200px;
        }
        .filter-section input[type="number"] {
            width: 120px;
        }
        .filter-section button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .filter-section button:hover {
            background: #2980b9;
        }
        .filter-section .reset-btn {
            background: #95a5a6;
        }
        .filter-section .reset-btn:hover {
            background: #7f8c8d;
        }
        .filter-label {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>Lista e Produkteve</h1>
    <a href="{{ route('products.create') }}" class="btn-create">+ Shto Produkt të Ri</a>

    <div class="filter-section">
        <form method="GET" action="{{ route('products.index') }}">
            <input 
                type="text" 
                name="search" 
                placeholder="🔍 Kërko produkte..." 
                value="{{ request('search') }}"
            >
            
            <span class="filter-label">Çmimi:</span>
            <input 
                type="number" 
                name="min_price" 
                placeholder="Min (€)" 
                value="{{ request('min_price') }}"
                {{-- // useri nuk mund të fusë numër negativ --}}
                min="0"
            >
            <span>-</span>
            <input 
                type="number" 
                name="max_price" 
                placeholder="Max (€)" 
                value="{{ request('max_price') }}"
                min="0"
            >
            
            <button type="submit">Filtro</button>
            <a href="{{ route('products.index') }}">
                <button type="button" class="reset-btn">Pastro</button>
            </a>
        </form>
    </div>

    <div class="products-grid">
        @foreach($products as $product)
            <div class="product-card">
                <img src="{{ $product['foto'] }}" alt="{{ $product['emri'] }}">
                <h3>{{ $product['emri'] }}</h3>
                <div class="price">{{ $product['cmimi'] }}€</div>
                <div class="actions">
                    <a href="{{ route('products.show', $product['id']) }}">Shiko</a>
                    <a href="{{ route('products.edit', $product['id']) }}">Ndrysho</a>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
