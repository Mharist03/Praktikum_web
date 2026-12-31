<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - Katalog Buku Laboratorium</title>
</head>
<body>
    <h1>Login Katalog Buku Laboratorium</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <p>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </p>
        <p>
            <label for="password">Kata Sandi:</label><br>
            <input type="password" id="password" name="password" required>
        </p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>