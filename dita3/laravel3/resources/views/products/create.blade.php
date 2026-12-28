<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Produkt të Ri</title>
    <link rel="stylesheet" href="{{ asset('products.css') }}">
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
            <input type="text" id="emri" name="emri" value="{{ old('emri') }}" maxlength="255" required>
            @error('emri')
                <p class="error">Shkruaj emrin e produktit.</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="cmimi">Çmimi (€):</label>
            {{-- lejon numra me decimal përdoret për çmime dhe vlera monetare --}}
            <input type="number" id="cmimi" name="cmimi" value="{{ old('cmimi') }}" min="0" step="0.01" required>
            @error('cmimi')
                <p class="error">Shkruaj një çmim prej 0 € ose më shumë.</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="foto">Linku i fotos (opsional)</label>
            <input type="url" id="foto" name="foto" value="{{ old('foto') }}" placeholder="https://example.com/foto.jpg">
            @error('foto')
                <p class="error">Shkruaj një link që fillon me http:// ose https://.</p>
            @enderror
        </div>

        <button type="submit" class="button">Shto produktin</button>
    </form>
</body>
</html>
