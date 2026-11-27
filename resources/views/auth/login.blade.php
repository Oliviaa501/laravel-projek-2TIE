<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk penjual · Kebun & Dapur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5" style="max-width:480px"><a href="/" class="text-decoration-none">← Kembali ke toko</a>
        <section class="card border-0 shadow-sm p-4 mt-4">
            <h1 class="h3">Masuk panel penjual</h1>
            <p class="text-secondary">Kelola produk, pesanan, pelanggan, dan bon.</p>
            <form method="POST" action="{{ route('login.store') }}">@csrf<label class="form-label">Email</label><input
                    class="form-control mb-3" name="email" type="email" required autofocus
                    value="{{ old('email') }}"><label class="form-label">Kata sandi</label><input
                    class="form-control mb-3" name="password" type="password" required><label class="mb-3"><input
                        type="checkbox" name="remember" value="1"> Ingat saya</label><button
                    class="btn btn-success w-100">Masuk</button>@error('email')<div class="text-danger mt-3">{{ $message
                    }}</div>@enderror</form>
        </section>
    </main>
</body>

</html>