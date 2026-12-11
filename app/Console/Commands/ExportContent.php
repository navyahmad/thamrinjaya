<?php

namespace App\Console\Commands;

use Database\Seeders\KontenSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportContent extends Command
{
    protected $signature = 'konten:export';

    protected $description = 'Ekspor konten situs (tanpa akun dan pesan masuk) ke database/data/konten.json';

    public function handle(): int
    {
        $data = [];
        foreach (KontenSeeder::TABLES as $table) {
            $query = DB::table($table);
            if (! in_array($table, ['company_service', 'content_initializations'], true)) {
                $query->orderBy('id');
            }
            // Kolom turunan database (generated) tidak boleh diisi ulang saat impor.
            $data[$table] = $query->get()->map(fn (object $row): array => Arr::except((array) $row, 'holding_slot'))->all();
        }

        File::ensureDirectoryExists(database_path('data'));
        File::put(database_path('data/konten.json'), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR).PHP_EOL);
        $this->info('Konten diekspor ke database/data/konten.json');

        return self::SUCCESS;
    }
}
