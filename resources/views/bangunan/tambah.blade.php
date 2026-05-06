<!DOCTYPE html>
<html>
<head>
    <title>Tambah Bangunan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h2>Tambah Data Bangunan</h2>
    <form action="{{ route('bangunan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Luas Kamar (m²)</label>
            <input type="number" step="0.01" name="luas_kamar" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Kamar</label>
            <select name="jenis_kamar" class="form-control">
                <option value="campuran">Campuran</option>
                <option value="laki-laki">Laki-laki</option>
                <option value="perempuan">Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Status Kamar</label>
            <select name="is_full" class="form-control">
                <option value="0">Tersedia</option>
                <option value="1">Penuh</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('bangunan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>