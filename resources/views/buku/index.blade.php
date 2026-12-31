<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Buku Laboratorium</title>
</head>
<body>
    <h1>Daftar Buku Laboratorium</h1>
    <p>Masuk sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    <hr>

    <form method="GET" action="{{ route('buku.index') }}">
        <p>
            <label for="cari">Cari judul:</label>
            <input type="text" id="cari" name="cari" value="{{ $cari }}">

            <label for="kategori_id">Kategori:</label>
            <select id="kategori_id" name="kategori_id">
                <option value="">Semua</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected((string) $kategoriId === (string) $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Terapkan</button>
            <a href="{{ route('buku.index') }}">Reset</a>
        </p>
    </form>

    @can('kelola-buku')
        <p><a href="{{ route('buku.create') }}">Tambah Buku</a></p>
    @endcan

    @if (session('status'))
        <p><strong>{{ session('status') }}</strong></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>
                @can('kelola-buku')
                    <th>Aksi</th>
                @endcan
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $buku)
                <tr>
                    <td>{{ $buku->kode }}</td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->kategori->nama }}</td>
                    @can('kelola-buku')
                        <td>
                            <a href="{{ route('buku.edit', $buku) }}">Ubah</a>
                            <form method="POST" action="{{ route('buku.destroy', $buku) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->can('kelola-buku') ? 4 : 3 }}">
                        Buku tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>