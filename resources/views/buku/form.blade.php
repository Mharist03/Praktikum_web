<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $isEdit ? 'Ubah Buku' : 'Tambah Buku' }}</title>
</head>
<body>
    <h1>{{ $isEdit ? 'Ubah Buku' : 'Tambah Buku' }}</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $isEdit ? route('buku.update', $buku) : route('buku.store') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <p>
            <label for="kode">Kode:</label><br>
            <input type="text" id="kode" name="kode" value="{{ old('kode', $buku->kode) }}" required>
        </p>

        <p>
            <label for="judul">Judul:</label><br>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
        </p>

        <p>
            <label for="kategori_id">Kategori:</label><br>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected((string) old('kategori_id', $buku->kategori_id) === (string) $kategori->id)>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
        <a href="{{ route('buku.index') }}">Kembali</a>
    </form>
</body>
</html>