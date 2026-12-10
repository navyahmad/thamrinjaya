<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Foto tampak depan terbaru untuk Multipack, Sinar Jaya, dan Top Printing. Dipakai di portal grup dan di halaman
 * masing-masing unit. Aman dijalankan ulang.
 * php artisan db:seed --class=FrontPhotosSeeder
 */
class FrontPhotosSeeder extends Seeder
{
    private const PHOTOS = [
        'multipack' => 'images/multipack-depan.webp',
        'sinar-jaya' => 'images/sinar-jaya-depan.webp',
        'top-printing' => 'images/top-printing-depan.webp',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::PHOTOS as $slug => $path) {
                Company::where('slug', $slug)->firstOrFail()->update(['banner_path' => $path]);
            }
        });
    }
}
