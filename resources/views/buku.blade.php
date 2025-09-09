<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku</title>
</head>
<body>
    <h1>Daftar Buku</h1>
    <ul>
        @foreach ($buku as $item)
            <li>{{ $item->judul }} oleh {{ $item->pengarang }}</li>
        @endforeach
    </ul>
</body>
</html>