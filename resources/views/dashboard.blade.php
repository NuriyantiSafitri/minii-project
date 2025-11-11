<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Pengguna & Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
        }
        h1, h2 {
            color: #333;
        }
        form {
            margin-bottom: 20px;
        }
        input, button {
            padding: 6px;
            margin: 4px;
        }
        ul {
            list-style-type: none;
            padding-left: 0;
        }
        li {
            background-color: #fff;
            margin-bottom: 8px;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .logout-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            float: right;
        }
        .success {
            color: green;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Dashboard</h1>

    <!-- Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>

    <div style="clear:both;"></div>

    {{-- ===================================== --}}
    {{-- Bagian 1: Daftar Pengguna dan Profil --}}
    {{-- ===================================== --}}
    <section>
        <h2>Daftar Pengguna dan Profil</h2>
        <ul>
            @foreach ($users as $user)
                <li>
                    <strong>{{ $user->name }}</strong> ({{ $user->email }})
                    @if ($user->profile)
                        <br>Alamat: {{ $user->profile->alamat }}
                        <br>No HP: {{ $user->profile->no_hp }}
                    @else
                        <br><em>Belum ada profil</em>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

    <hr>

    {{-- ================================ --}}
    {{-- Bagian 2: Manajemen Produk --}}
    {{-- ================================ --}}
    <section>
        <h2>Daftar Produk</h2>

        <!-- Pesan Error -->
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Pesan Sukses -->
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Tambah Produk -->
        <form action="{{ route('produk.store') }}" method="POST">
            @csrf
            <input type="text" name="nama" placeholder="Nama Produk" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <button type="submit">Tambah Produk</button>
        </form>

        <ul>
            @foreach ($produks as $index => $p)
                <li>
                    {{ $produks->firstItem() + $index }}. 
                    <strong>{{ $p->nama }}</strong> - Rp{{ number_format($p->harga, 0, ',', '.') }} (stok: {{ $p->stok }})
                    <br><small>Ditambahkan oleh: {{ $p->user->name }}</small>

                    <!-- Form Edit -->
                    <form action="{{ route('produk.update', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama" value="{{ $p->nama }}" required>
                        <input type="number" name="harga" value="{{ $p->harga }}" required>
                        <input type="number" name="stok" value="{{ $p->stok }}" required>
                        <button type="submit">Edit</button>
                    </form>

                    <!-- Form Hapus -->
                    <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <!-- Pagination -->
        <div style="margin-top: 20px;">
            {{ $produks->links() }}
        </div>
    </section>
</body>
</html>
