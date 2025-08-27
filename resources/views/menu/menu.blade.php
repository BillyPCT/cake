<!-- resources/views/menu/menu.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <div class="container">
        <h2 class="mb-4">Tambah Menu Produk</h2>

        <!-- Notifikasi success -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form tambah menu -->
        <form action="{{ route('tambahmenuproses') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <a class="text-sm text-gray-600 hover:text-gray-800 hover:underline" href="{{ route('dashboard.admin') }}">
                                   Kembali ke halaman beranda
                                </a>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="namaproduk" class="form-control" required>
                @error('namaproduk') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="gambarproduk" class="form-control">
                @error('gambarproduk') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>
                <textarea name="deskripsiproduk" class="form-control" rows="3"></textarea>
                @error('deskripsiproduk') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" min="0" required>
                @error('stok') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Ready">Ready</option>
                    <option value="preorder">Preorder</option>
                </select>
                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>

        <hr class="my-4">

        <h4>Daftar Menu Produk</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Gambar</th>
                    <th>Deskripsi</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    <tr>
                        <td>{{ $item->namaproduk }}</td>
                        <td>
                            @if($item->gambarproduk)
                                <img src="{{ asset('storage/'.$item->gambarproduk) }}" width="80">
                            @else
                                <span>-</span>
                            @endif
                        </td>
                        <td>{{ $item->deskripsiproduk ?? '-' }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
