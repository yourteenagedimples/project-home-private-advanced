<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kategori dan Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="mb-4">Daftar Kategori dan Produk</h1>

        @foreach($categories as $category)
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $category->name }}</h5>
                </div>
                <div class="card-body">
                    @if($category->products->count() > 0)
                        <ul class="list-group">
                            @foreach($category->products as $product)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $product->name }}
                                    <span class="badge bg-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Belum ada produk dalam kategori ini.</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>