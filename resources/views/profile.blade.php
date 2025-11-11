<h1>Profil Pengguna</h1>

<p>Nama: {{ $user->name }}</p>
<p>Email: {{ $user->email }}</p>

@if ($user->profile)
    <p>Alamat: {{ $user->profile->alamat }}</p>
    <p>No HP: {{ $user->profile->no_hp }}</p>
    <p>Tanggal Lahir: {{ $user->profile->tanggal_lahir }}</p>
@else
    <p><em>Belum ada data profil</em></p>
@endif
