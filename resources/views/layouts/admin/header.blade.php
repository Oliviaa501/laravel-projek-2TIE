{{-- Bar atas panel penjual --}}
<header class="admin-top">
    <div class="admin-top-in">
        <b>@yield('judul-header', 'Panel Penjual')</b>
        <div class="row">
            <span class="mut">Halo, {{ auth()->user()->name ?? 'Penjual' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn s o">Keluar</button>
            </form>
        </div>
    </div>
</header>
