<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['emri'] }}</title>
    <link rel="stylesheet" href="{{ asset('products.css') }}">
</head>
<body>
    <a href="{{ route('products.index') }}" class="btn-back">← Kthehu te lista</a>

    <div class="product-detail">
        @if (!empty($product['foto']))
            <img class="product-image" src="{{ $product['foto'] }}" alt="{{ $product['emri'] }}">
        @else
            <div class="product-image placeholder">Pa foto</div>
        @endif
        <h1>{{ $product['emri'] }}</h1>
        <div class="price">{{ $product['cmimi'] }}€</div>
        <div class="info">ID: {{ $product['id'] }}</div>

        <div class="actions">
            <a href="{{ route('products.edit', $product['id']) }}">Ndrysho Produktin</a>
        </div>
    </div>
</body>
</html>
