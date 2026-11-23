<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
</head>
<body>

    <h1>Daftar Buku</h1>

    <form action="{{ route('buku.index') }}" method="GET">
        <input
            type="text"
            name="cari"
            placeholder="Cari judul buku..."
            value="{{ $cari }}"
        >
        <button type="submit">Cari</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    <br>

    @if (count($buku) > 0)
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $item)
                    <tr>
                        <td>{{ $item['kode'] }}</td>
                        <td>{{ $item['judul'] }}</td>
                        <td>
                            <a href="{{ route('buku.show', $item['kode']) }}">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Data buku tidak ditemukan.</p>
    @endif

</body>
</html>
