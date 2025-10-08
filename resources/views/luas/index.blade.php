<!DOCTYPE html>
<html>
<head>
    <title>Hitung Luas Bangun Datar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-primary text-white text-center">
            <h2>Hitung Luas Bangun Datar</h2>
        </div>
        <div class="card-body">

            <form id="formLuas">
                <div class="mb-3">
                    <label class="form-label">Pilih Bangun Datar:</label>
                    <select name="bangun" id="bangun" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="persegi_panjang">Persegi Panjang</option>
                        <option value="segitiga">Segitiga</option>
                        <option value="lingkaran">Lingkaran</option>
                    </select>
                </div>

                <!-- Input Persegi Panjang -->
                <div id="formPersegiPanjang" class="d-none">
                    <div class="mb-3">
                        <label class="form-label">Panjang:</label>
                        <input type="number" id="panjang" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lebar:</label>
                        <input type="number" id="lebar" class="form-control">
                    </div>
                </div>

                <!-- Input Segitiga -->
                <div id="formSegitiga" class="d-none">
                    <div class="mb-3">
                        <label class="form-label">Alas:</label>
                        <input type="number" id="alas" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tinggi:</label>
                        <input type="number" id="tinggi" class="form-control">
                    </div>
                </div>

                <!-- Input Lingkaran -->
                <div id="formLingkaran" class="d-none">
                    <div class="mb-3">
                        <label class="form-label">Jari-jari:</label>
                        <input type="number" id="jari" class="form-control">
                    </div>
                </div>

                <button type="button" class="btn btn-success" onclick="hitungLuas()">Hitung Luas</button>
            </form>

            <!-- Hasil -->
            <div id="hasil" class="alert alert-info mt-4 d-none"></div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const bangunSelect = document.getElementById('bangun');
    const formPersegiPanjang = document.getElementById('formPersegiPanjang');
    const formSegitiga = document.getElementById('formSegitiga');
    const formLingkaran = document.getElementById('formLingkaran');
    const hasilDiv = document.getElementById('hasil');

    // tampilkan input sesuai pilihan
    bangunSelect.addEventListener('change', function() {
        formPersegiPanjang.classList.add('d-none');
        formSegitiga.classList.add('d-none');
        formLingkaran.classList.add('d-none');
        
        if (this.value === 'persegi_panjang') {
            formPersegiPanjang.classList.remove('d-none');
        } else if (this.value === 'segitiga') {
            formSegitiga.classList.remove('d-none');
        } else if (this.value === 'lingkaran') {
            formLingkaran.classList.remove('d-none');
        }
    });

    // fungsi hitung luas
    function hitungLuas() {
        const bangun = bangunSelect.value;
        let hasil = 0;

        if (bangun === 'persegi_panjang') {
            let panjang = parseFloat(document.getElementById('panjang').value) || 0;
            let lebar = parseFloat(document.getElementById('lebar').value) || 0;
            hasil = panjang * lebar;
            hasilDiv.innerHTML = `Luas Persegi Panjang = <b>${hasil}</b>`;
        } else if (bangun === 'segitiga') {
            let alas = parseFloat(document.getElementById('alas').value) || 0;
            let tinggi = parseFloat(document.getElementById('tinggi').value) || 0;
            hasil = 0.5 * alas * tinggi;
            hasilDiv.innerHTML = `Luas Segitiga = <b>${hasil}</b>`;
        } else if (bangun === 'lingkaran') {
            let jari = parseFloat(document.getElementById('jari').value) || 0;
            hasil = 3.14 * Math.pow(jari, 2);
            hasilDiv.innerHTML = `Luas Lingkaran = <b>${hasil}</b>`;
        } else {
            hasilDiv.innerHTML = `<b>Silakan pilih bangun datar terlebih dahulu.</b>`;
        }

        hasilDiv.classList.remove('d-none');
    }
</script>
</body>
</html>