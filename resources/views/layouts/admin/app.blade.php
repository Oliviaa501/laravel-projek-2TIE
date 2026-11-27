<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', config('toko.nama'))</title>
    @include('layouts.admin.css')
</head>

<body class="admin">
    <div class="admin-shell">
        @include('layouts.admin.sidebar')

        <div class="admin-main">
            @include('layouts.admin.header')

            <main class="wrap">
                @if(session('sukses'))<div class="flash" role="status">{{ session('sukses') }}</div>@endif
                @if(session('galat'))<div class="flash err" role="alert">{{ session('galat') }}</div>@endif
                @if($errors->any())<div class="flash err" role="alert">
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>@endif
                @yield('isi')
            </main>

            @include('layouts.admin.footer')
        </div>
    </div>

    @include('layouts.admin.js')
    @stack('skrip')
</body>

</html>
