<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Çmimi i Bitcoin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white d-flex align-items-center justify-content-center" style="height: 100vh;">
    {{-- <div class="text-center">
        <h1 class="mb-4">💰 Çmimi aktual i Bitcoin</h1>

        @if ($price)
            <h2 class="display-4">$ {{ number_format($price, 2) }}</h2>
        @else
            <div class="alert alert-danger">Nuk mund të merret çmimi i Bitcoin për momentin.</div>
        @endif

        <p class="mt-4 text-muted">Të dhënat vijnë nga CoinGecko</p>
    </div> --}}

    <h1>Qmimi i BTC: ${{ $price }}</h1>
</body>
</html>
