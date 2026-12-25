<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use App\Support\Keranjang;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Perintah Blade baru: @rp($angka) menampilkan angka sebagai rupiah, contoh Rp68.000
        Blade::directive('rp', function ($angka) {
            return "<?php echo 'Rp' . number_format($angka, 0, ',', '.'); ?>";
        });

        // Kirim jumlah barang keranjang ke layout toko (untuk tombol Keranjang di header)
        View::composer('layouts.toko.app', function ($view) {
            $view->with('jumlahKeranjang', Keranjang::jumlah());
        });
    }
}
