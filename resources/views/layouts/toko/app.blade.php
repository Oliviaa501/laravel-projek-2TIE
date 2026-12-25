<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', config('toko.nama'))</title>
    @include('layouts.toko.css')
</head>

<body>
    @include('layouts.toko.header')

    <main class="wrap">
        @include('partials.pesan')
        @yield('isi')
    </main>

    @include('layouts.toko.footer')

    @include('layouts.toko.js')
    @stack('skrip')
</body>

</html>
