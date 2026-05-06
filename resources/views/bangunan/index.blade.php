<!DOCTYPE html>
<html>
<head>
    <title>Daftar Bangunan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h2>Daftar Bangunan</h2>
    <a href="{{ route('bangunan.create') }}" class="btn btn-primary mb-3">Tambah Bangunan</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Alamat</th>
                <th>Luas</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bangunans as $b)
            <tr>
                <td>{{ $b->alamat }}</td>
                <td>{{ $b->luas_kamar }} m²</td>
                <td>{{ ucfirst($b->jenis_kamar) }}</td>
                <td>{{ $b->is_full ? 'Penuh' : 'Tersedia' }}</td>
                <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('bangunan.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('bangunan.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>