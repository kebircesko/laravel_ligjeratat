<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Produkt të Ri</title>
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
            background: #27ae60;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #229954;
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
    
    <h1>Shto Produkt të Ri</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        {{-- perdoret @csrf per te mbrojtur formën nga sulmet CSRF (Cross-Site Request Forgery). Kjo siguron që vetëm forma që janë krijuar nga aplikacioni juaj mund të dërgohen dhe të pranohet nga serveri.
       Krijohet nje token ku ne baz te saj behet verifikimi i formës --}}
        <div class="form-group">
            <label for="emri">Emri i Produktit:</label>
            <input type="text" id="emri" name="emri" required>
        </div>

        <div class="form-group">
            <label for="cmimi">Çmimi (€):</label>
            {{-- lejon numra me decimal përdoret për çmime dhe vlera monetare --}}
            <input type="number" id="cmimi" name="cmimi" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="foto">URL e Fotos:</label>
            <input type="text" id="foto" name="foto" placeholder="https://example.com/image.jpg">
        </div>

        <button type="submit">Shto Produktin</button>
    </form>
</body>
</html>
