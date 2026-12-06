<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Koreksi kepemilikan produk: kemasan rokok dan tipping paper lembaran milik Sinar Jaya, sedangkan HTE Rotopack
 * hanya memegang tipping paper berbentuk gulungan. Empat produk lama Sinar Jaya dinonaktifkan (bukan dihapus),
 * jadi masih bisa diaktifkan atau dihapus lewat panel admin.
 *
 * Aman dijalankan ulang; produk dicocokkan lewat nama.
 * php artisan db:seed --class=SinarJayaHteProductsSeeder
 */
class SinarJayaHteProductsSeeder extends Seeder
{
    private const SINAR_JAYA = [
        'Kemasan Rokok Foil (Helium Blue Fans)',
        'Kemasan Rokok SKT (Kerbau Long Size)',
        'Kemasan Rokok Click (ABI Blueberry)',
        'Inner Frame Metalik (Silver & Gold)',
        'Tipping Paper Cetak (Titan & Emporium)',
        'Tipping Paper Variasi (Helium & ABI)',
    ];

    private const HTE = [
        'Tipping Paper Roll (Motif Cork)',
        'Tipping Paper Roll (Motif Biru)',
        'Tipping Paper Roll (Motif Abu-Abu)',
        'Tipping Paper Roll (Putih Polos)',
    ];

    private const OLD_SINAR_JAYA = ['Splicing Rokok', 'Filter Rokok', 'Tipping Paper', 'Cigarette Rods'];

    public function run(): void
    {
        $hte = Company::where('slug', 'hte-rotopack')->firstOrFail();
        $sinarJaya = Company::where('slug', 'sinar-jaya')->firstOrFail();

        DB::transaction(function () use ($hte, $sinarJaya): void {
            Product::where('company_id', $sinarJaya->id)->whereIn('name', self::OLD_SINAR_JAYA)->update(['is_active' => false]);

            foreach (self::SINAR_JAYA as $index => $name) {
                Product::whereIn('company_id', [$hte->id, $sinarJaya->id])->where('name', $name)
                    ->update(['company_id' => $sinarJaya->id, 'sort_order' => $index + 1, 'is_active' => true]);
            }
            foreach (self::HTE as $index => $name) {
                Product::whereIn('company_id', [$hte->id, $sinarJaya->id])->where('name', $name)
                    ->update(['company_id' => $hte->id, 'sort_order' => $index + 1, 'is_active' => true]);
            }
        });
    }
}
