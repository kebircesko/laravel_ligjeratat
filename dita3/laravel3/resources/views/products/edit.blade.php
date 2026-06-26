<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ndrysho Produktin: {{ $product['emri'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            background: #f39c12;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #e67e22;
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
            <input type="text" id="foto" name="foto" value="{{ $product['foto'] }}">
        </div>

        <button type="submit">Ruaj Ndryshimet</button>
    </form>
</body>
</html>
