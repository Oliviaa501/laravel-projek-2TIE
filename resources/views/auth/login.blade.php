<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk penjual · {{ config('toko.nama') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
    <script src="{{ asset('js/login.js') }}" defer></script>
</head>

<body>
    <main class="container py-5">
        <a href="/" class="back text-decoration-none">← Kembali ke toko</a>
        <section class="card border-0 p-4 mt-4">
            <div class="brand"><span>W</span>{{ config('toko.nama') }}</div>
            <h1 class="h3">Masuk panel penjual</h1>
            <p class="text-secondary">Kelola produk, pesanan, pelanggan, dan bon.</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label class="form-label" for="email">Email</label>
                <input class="form-control mb-3" id="email" name="email" type="email" placeholder="nama@email.com"
                    autocomplete="username" autocapitalize="none" required value="{{ old('email') }}"
                    {{ old('email') ? '' : 'autofocus' }}>
                <label class="form-label" for="password">Kata sandi</label>
                <div class="input-group mb-3">
                    <input class="form-control" id="password" name="password" type="password"
                        placeholder="Masukkan kata sandi" autocomplete="current-password" required
                        {{ old('email') ? 'autofocus' : '' }}>
                    <button class="btn" type="button" id="lihat" aria-controls="password">Lihat</button>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-success w-100" id="masuk">Masuk</button>
                @error('email')<div class="alert alert-danger mt-3 mb-0" role="alert">{{ $message }}</div>@enderror
            </form>
        </section>
    </main>
</body>

</html>
