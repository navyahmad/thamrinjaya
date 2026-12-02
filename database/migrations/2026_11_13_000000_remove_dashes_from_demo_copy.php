<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('section_items')->where('title', 'like', '% — %')->get(['id', 'title']) as $row) {
            $title = preg_replace('/^(Logo Klien \d+) — Demo$/u', '$1', $row->title);
            $title = preg_replace('/^(.+) — Data simulasi$/u', '$1 (Data simulasi)', $title);
            $title = preg_replace('/^Draf (Visi|Misi) — Demo$/u', 'Draf $1 (Demo)', $title);
            $title = str_replace(' — ', ': ', $title);
            DB::table('section_items')->where('id', $row->id)->update(['title' => $title]);
        }
        DB::table('page_sections')->where('subtitle', 'Demo — lokasi perusahaan belum ditentukan.')->update(['subtitle' => 'Demo: lokasi perusahaan belum ditentukan.']);
    }

    public function down(): void
    {
        // Copy cleanup only; the previous wording is not restored.
    }
};
