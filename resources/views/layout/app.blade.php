<!DOCTYPE html>
<html>
<head>
    <title>Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="/">APOTEK</a>
        <a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a>
        <a class="nav-link" href="{{ route('obat.index') }}">Obat</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>