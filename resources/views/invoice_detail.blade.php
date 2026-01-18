<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Offerte {{ $offerte['offertenummer'] }}</title>
</head>
<body>
    <h1>Offerte {{ $offerte['offertenummer'] }}</h1>
    <p>Klant: {{ $offerte['klant'] }}</p>
    <p>Bedrag: €{{ $offerte['bedrag'] }}</p>
    <a href="/offertes">Terug naar offertes</a>
</body>
</html>
