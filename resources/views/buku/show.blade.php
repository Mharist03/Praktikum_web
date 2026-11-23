<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku</title>
</head>
<body>

    <h1>Detail Buku</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Kode Buku</th>
            <td>{{ $buku['kode'] }}</td>
        </tr>
        <tr>
            <th>Judul Buku</th>
            <td>{{ $buku['judul'] }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('buku.index') }}">Kembali ke Daftar Buku</a>

</body>
</html>
