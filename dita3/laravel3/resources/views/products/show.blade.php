<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['emri'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .product-detail {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .product-detail img {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
        }
        .price {
            color: #e74c3c;
            font-size: 32px;
            font-weight: bold;
            margin: 20px 0;
        }
        .info {
            margin: 10px 0;
            color: #666;
        }
        .actions {
            margin-top: 30px;
        }
        .actions a {
            display: inline-block;
            margin-right: 10px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .actions a:hover {
            background: #2980b9;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <a href="{{ route('products.index') }}" class="btn-back">← Kthehu te lista</a>
    
    <div class="product-detail">
        <img src="{{ $product['foto'] }}" alt="{{ $product['emri'] }}">
        <h1>{{ $product['emri'] }}</h1>
        <div class="price">{{ $product['cmimi'] }}€</div>
        <div class="info">ID: {{ $product['id'] }}</div>
        
        <div class="actions">
            <a href="{{ route('products.edit', $product['id']) }}">Ndrysho Produktin</a>
        </div>
    </div>
</body>
</html>
