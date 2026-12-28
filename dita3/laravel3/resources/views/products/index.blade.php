<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista e Produkteve</title>
    <link rel="stylesheet" href="{{ asset('products.css') }}">
</head>
<body>
    <header class="page-header">
        <h1>Lista e produkteve</h1>
        <a href="{{ route('products.create') }}" class="button">+ Shto produkt</a>
    </header>

    @if (session('success'))
        <p class="success" role="status">{{ session('success') }}</p>
    @endif

    <div class="filter-section">
        <form method="GET" action="{{ route('products.index') }}">
            <input
                type="text"
                name="search"
                aria-label="Kërko produkte"
                placeholder="Kërko sipas emrit"
                value="{{ request('search') }}"
            >

            <span class="filter-label">Çmimi:</span>
            <input
                type="number"
                name="min_price"
                aria-label="Çmimi minimal"
                placeholder="Min (€)"
                value="{{ request('min_price') }}"
                {{-- // useri nuk mund të fusë numër negativ --}}
                min="0"
                step="0.01"
            >
            <span>-</span>
            <input
                type="number"
                name="max_price"
                aria-label="Çmimi maksimal"
                placeholder="Max (€)"
                value="{{ request('max_price') }}"
                min="0"
                step="0.01"
            >

            <button type="submit" class="button">Filtro</button>
            <a href="{{ route('products.index') }}" class="button button-secondary">Pastro</a>
        </form>
    </div>

    <div class="products-grid">
        @forelse ($products as $product)
            <article class="product-card">
                @if (!empty($product['foto']))
                    <img class="product-image" src="{{ $product['foto'] }}" alt="{{ $product['emri'] }}">
                @else
                    <div class="product-image placeholder">Pa foto</div>
                @endif
                <h2>{{ $product['emri'] }}</h2>
                <div class="price">{{ $product['cmimi'] }}€</div>
                <div class="actions">
                    <a class="button" href="{{ route('products.show', $product['id']) }}">Shiko</a>
                    <a class="button button-secondary" href="{{ route('products.edit', $product['id']) }}">Ndrysho</a>
                </div>
            </article>
        @empty
            <p>Nuk u gjet asnjë produkt.</p>
        @endforelse
    </div>
</body>
</html>
