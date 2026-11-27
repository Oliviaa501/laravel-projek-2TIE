<?php

namespace App\Providers;

use App\Support\Keranjang;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // @rp($angka) -> Rp68.000
        Blade::directive('rp', fn ($expression) => "<?php echo 'Rp' . number_format($expression, 0, ',', '.'); ?>");

        // Jumlah barang di tombol Keranjang pada header
        View::composer('layouts.app', fn ($view) => $view->with('jumlahKeranjang', Keranjang::jumlah()));
    }
}
