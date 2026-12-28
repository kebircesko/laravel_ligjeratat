<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ndrysho Produktin: {{ $product['emri'] }}</title>
    <link rel="stylesheet" href="{{ asset('products.css') }}">
</head>
<body>
    <a href="{{ route('products.index') }}" class="btn-back">← Kthehu te lista</a>

    <h1>Ndrysho Produktin</h1>

    <form action="{{ route('products.update', $product['id']) }}" method="POST">
        @csrf
        @method('PUT')
        {{-- HTML nuk e njeh PUT, kështu që Laravel përdor një input të fshehtë për me e simulu atë --}}
        {{-- GET përdoret për me marrë të dhëna nga serveri --}}
        {{-- POST përdoret për me dërgu data te serveri --}}
        {{-- PUT përdoret për me ndryshu data ekzistuese --}}
        {{-- DELETE përdoret për me fshi data nga serveri --}}
        <div class="form-group">
            <label for="emri">Emri i Produktit:</label>
            <input type="text" id="emri" name="emri" value="{{ $product['emri'] }}" required>
        </div>

        <div class="form-group">
            <label for="cmimi">Çmimi (€):</label>
            <input type="number" id="cmimi" name="cmimi" value="{{ $product['cmimi'] }}" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="foto">URL e Fotos:</label>
            <input type="url" id="foto" name="foto" value="{{ $product['foto'] ?? '' }}">
        </div>

        <button type="submit" class="button">Ruaj ndryshimet</button>
    </form>
</body>
</html>
