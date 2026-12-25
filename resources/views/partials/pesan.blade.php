{{-- Pesan sukses, pesan error, dan daftar kesalahan isian. Dipakai layout toko dan layout admin. --}}
@if(session('success'))
<div class="flash" role="status">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="flash err" role="alert">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="flash err" role="alert">
    <ul>
        @foreach($errors->all() as $pesan)
        <li>{{ $pesan }}</li>
        @endforeach
    </ul>
</div>
@endif
