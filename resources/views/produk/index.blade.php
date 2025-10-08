<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Daftar Produk</h2>
    <table class="table table-bordered table-striped shadow-sm bg-white">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produks as $produk)
                <tr>
                    <td>{{ $produk->id }}</td>
                    <td>{{ $produk->name }}</td>
                    <td>Rp {{ number_format($produk->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <div style="margin-bottom: 12px">
                <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah Produk</a>
                <a href="{{ route('produk.create') }}" class="btn btn-warning">Edit Produk</a>
            </div>
        </tbody>
    </table>
    
</div>
</body>
</html>