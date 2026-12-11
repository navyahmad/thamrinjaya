<?php

namespace Database\Seeders;

use App\Models\Site;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Logo klien grup untuk portal holding. Berkas berada di public/images/clients dan berawalan nomor urut,
 * misalnya 01-panasonic-gobel.webp. Nama klien diambil dari nama berkas sumber (folder company_logos).
 *
 * Aman dijalankan ulang: item dicocokkan lewat kunci client-NN, jadi urutan dan logo diperbarui tanpa duplikat.
 * php artisan db:seed --class=GroupClientLogosSeeder
 */
class GroupClientLogosSeeder extends Seeder
{
    private const NAMES = [
        '01' => 'PT. Panasonic Gobel Life Solutions Manufacturing Indonesia',
        '02' => 'PT. Aneka Tuna Indonesia',
        '03' => 'PT. Greenfields Indonesia',
        '04' => 'PT. Charoen Pokphand Indonesia Tbk',
        '05' => 'PT. Petro Kimia Kayaku',
        '06' => 'PT. Adco Pakis Mas Aerostreet',
        '07' => 'PT. Kondang Impor Ekspor Konimex',
        '08' => 'PT. Lesaffre Sari Nusa',
        '09' => 'PT. Bumi Menara Internusa',
        '10' => 'PT. Kosmetikatama Super Indah Inez',
        '11' => 'PT. Multi Sarana Indotani',
        '12' => 'PT. Sejahtera Lestari Farma',
        '13' => 'PT. Saf Indonusa',
        '14' => 'PT. Biru Laut Nusantara',
        '15' => 'PT. Marindo Makmur Usaha Jaya',
        '16' => 'PT. Agaricus Sido Makmur Sentosa',
        '18' => 'PT. Multi Arthamas Glass Industry',
        '19' => 'PT. Revolusi Sejuta Rasa',
        '20' => 'PT. Serim Indonesia',
        '21' => 'PT. Sinar Bulan Purnama',
        '22' => 'PT. Kirana Food International',
        '23' => 'PT. Satu Enam Delapan Benoa',
        '25' => 'CV. Sari Bakery',
        '26' => 'PT. Samudra Agrikultur Indonesia',
        '28' => 'PT. Gerongan Surajaya',
        '29' => 'PT. Karya Sehati Mandiri',
        '30' => 'PT. Mestika Nusantara Agrokimia',
        '31' => 'PT. Arinna Makmur Sentosa',
        '33' => 'PT. Azka Mulia Internasional',
        '34' => 'PT. Csxtra Kontainer Interna',
        '35' => 'PT. Eka Artha Cipta',
        '36' => 'PT. Indo Lada Surya',
        '37' => 'PT. Jaya Putra Dewata',
        '38' => 'Rahisa Bakery',
        '39' => 'PT. Roi Surya Farma Prima',
        '40' => 'PT. Serba Gurih',
        '41' => 'Usfariati Bakery',
        '42' => 'Castrol',
    ];

    public function run(): void
    {
        $site = Site::whereNull('company_id')->where('slug', 'group')->firstOrFail();
        $section = $site->pages()->where('slug', 'home')->firstOrFail()->sections()->where('type', 'clients')->firstOrFail();
        $files = collect(glob(public_path('images/clients/*.webp')))->sort()->values();

        DB::transaction(function () use ($section, $files): void {
            $section->update([
                'title' => 'Klien Kami',
                'subtitle' => 'Perusahaan yang telah bekerja sama dengan unit usaha Thamrin Jaya Group.',
                'is_active' => true,
            ]);
            $keep = [];
            foreach ($files as $index => $path) {
                $file = basename($path);
                $number = substr($file, 0, 2);
                $name = self::NAMES[$number] ?? Str::headline(substr($file, 3, -5));
                $keep[] = $key = 'client-'.$number;
                $section->items()->updateOrCreate(['key' => $key], [
                    'title' => $name,
                    'image_path' => 'images/clients/'.$file,
                    'image_alt' => 'Logo '.$name,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
            $section->items()->whereNotIn('key', $keep)->delete();
        });
    }
}
