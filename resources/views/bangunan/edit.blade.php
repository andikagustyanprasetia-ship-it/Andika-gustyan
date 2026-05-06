<!DOCTYPE html>
<html>
<head>
    <title>Edit Bangunan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h2>Edit Data Bangunan</h2>
    <form action="{{ route('bangunan.update', $bangunan->id) }}" method="POST">
        @csrf
        @method('PUT') 
        
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $bangunan->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Luas Kamar (m²)</label>
            <input type="number" step="0.01" name="luas_kamar" value="{{ $bangunan->luas_kamar }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Kamar</label>
            <select name="jenis_kamar" class="form-control">
                <option value="campuran" {{ $bangunan->jenis_kamar == 'campuran' ? 'selected' : '' }}>Campuran</option>
                <option value="laki-laki" {{ $bangunan->jenis_kamar == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="perempuan" {{ $bangunan->jenis_kamar == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Status Kamar</label>
            <select name="is_full" class="form-control">
                <option value="0" {{ $bangunan->is_full == 0 ? 'selected' : '' }}>Tersedia</option>
                <option value="1" {{ $bangunan->is_full == 1 ? 'selected' : '' }}>Penuh</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ $bangunan->harga }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Data</button>
        <a href="{{ route('bangunan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>