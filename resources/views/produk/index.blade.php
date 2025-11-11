<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>
</head>
<body>
    <h1>Daftar Produk</h1>

    <!-- Pesan Error -->
@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif

@foreach ($produks as $p)
    <li>
        <strong>{{ $p->nama }}</strong> - Rp{{ number_format($p->harga, 0, ',', '.') }} (stok: {{ $p->stok }})
        <br><small>Ditambahkan oleh: {{ $p->user->name }}</small>
    </li>
@endforeach


<!-- Pesan Sukses -->
@if (session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif


    <!-- Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST" style="text-align:right;">
        @csrf
        <button type="submit" style="background-color:red; color:white; border:none; padding:6px 12px; border-radius:4px;">
            Logout
        </button>
    </form>

    <!-- Form Tambah Produk -->
    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit">Tambah</button>
    </form>

    <hr>

    <!-- Daftar Produk -->
    <ul>
        @foreach ($produks as $index => $p)
    <li>
        {{ $produks->firstItem() + $index }}. 
        <strong>{{ $p->nama }}</strong> - Rp{{ number_format($p->harga, 0, ',', '.') }} (stok: {{ $p->stok }})
    </li>
@endforeach

        <!-- Navigasi Pagination -->
<div style="margin-top: 20px;">
    {{ $produks->links() }}

       @foreach ($produks as $p)
            <li>
                <strong>{{ $p->nama }}</strong> - Rp{{ number_format($p->harga, 0, ',', '.') }} (stok: {{ $p->stok }})

                <!-- Tombol Edit -->
                <form action="{{ route('produk.update', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="text" name="nama" value="{{ $p->nama }}" required>
                    <input type="number" name="harga" value="{{ $p->harga }}" required>
                    <input type="number" name="stok" value="{{ $p->stok }}" required>
                    <button type="submit">Edit</button>
                </form>

                <!-- Tombol Hapus -->
                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
</body>
</html>

