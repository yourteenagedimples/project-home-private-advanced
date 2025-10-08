<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Barang</h4>
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>OoOops!!</strong> Ada kesalahan pada input Anda. <br><br>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('barangs.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">stock</label>
                        <input type="number" name="stock" class="form-control" placeholder="Masukkan jumlah stok">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">harga</label>
                        <input type="number" step="0.01" name="harga" class="form-control" placeholder="Masukkan harga">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">exp_date</label>
                        <input type="date" name="exp_date" class="form-control">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barangs.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
</html>