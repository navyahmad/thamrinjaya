<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Menyamakan konten situs dengan berkas database/data/konten.json (hasil `php artisan konten:export`).
 * Konten lama di database ini DIGANTI; akun pengguna dan pesan masuk tidak disentuh.
 * Konten lama dicadangkan dulu ke storage/app/private sebelum diganti.
 * php artisan db:seed --class=KontenSeeder
 */
class KontenSeeder extends Seeder
{
    /** Urutan induk ke anak, dipakai saat memasukkan data. Penghapusan memakai urutan sebaliknya. */
    public const TABLES = [
        'companies', 'services', 'sites', 'pages', 'page_sections', 'section_items', 'company_service',
        'products', 'pillars', 'process_steps', 'menus', 'menu_items', 'content_initializations',
    ];

    public function run(): void
    {
        $data = json_decode(File::get(database_path('data/konten.json')), true, flags: JSON_THROW_ON_ERROR);

        $this->backup();

        DB::transaction(function () use ($data): void {
            // Perusahaan tidak dihapus karena pesan masuk merujuk kepadanya.
            foreach ($data['companies'] as $company) {
                $slug = DB::table('companies')->where('id', $company['id'])->value('slug');
                if ($slug !== null && $slug !== $company['slug']) {
                    throw new RuntimeException("Perusahaan #{$company['id']} di database ini adalah '{$slug}', bukan '{$company['slug']}'.");
                }
                DB::table('companies')->updateOrInsert(['id' => $company['id']], $company);
            }

            foreach (array_reverse(array_slice(self::TABLES, 1)) as $table) {
                if ($table === 'menu_items') {
                    DB::table($table)->update(['parent_id' => null]);
                }
                DB::table($table)->delete();
            }

            foreach (array_slice(self::TABLES, 1) as $table) {
                $rows = $data[$table];
                if ($table === 'menu_items') {
                    // Induk menu bisa berada setelah anaknya, jadi parent_id diisi belakangan.
                    $rows = array_map(fn (array $row): array => [...$row, 'parent_id' => null], $rows);
                }
                foreach (array_chunk($rows, 50) as $chunk) {
                    DB::table($table)->insert($chunk);
                }
            }

            foreach ($data['menu_items'] as $item) {
                if ($item['parent_id'] !== null) {
                    DB::table('menu_items')->where('id', $item['id'])->update(['parent_id' => $item['parent_id']]);
                }
            }
        });
    }

    private function backup(): void
    {
        $current = [];
        foreach (self::TABLES as $table) {
            $current[$table] = DB::table($table)->get()->map(fn (object $row): array => Arr::except((array) $row, 'holding_slot'))->all();
        }
        $path = storage_path('app/private/konten-cadangan-'.now()->format('Ymd-His').'.json');
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode($current, JSON_THROW_ON_ERROR));
        $this->command?->info('Cadangan konten lama: '.$path);
    }
}
