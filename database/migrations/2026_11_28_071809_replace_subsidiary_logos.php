<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const LOGOS = [
        'images/multipack.webp' => 'images/multipack.png',
        'images/multipack-light.webp' => 'images/multipack-light.png',
        'images/hterootopack.webp' => 'images/hterootopack.png',
        'images/hterootopack-light.webp' => 'images/hterootopack-light.png',
        'images/maxtech.webp' => 'images/maxtech.png',
        'images/maxtech-light.webp' => 'images/maxtech-light.png',
        'images/sinarjaya.webp' => 'images/sinarjaya.png',
        'images/sinarjaya-light.webp' => 'images/sinarjaya-light.png',
    ];

    public function up(): void
    {
        foreach (self::LOGOS as $oldPath => $newPath) {
            DB::table('sites')->where('logo_path', $oldPath)->update(['logo_path' => $newPath]);
        }
    }

    public function down(): void
    {
        foreach (self::LOGOS as $oldPath => $newPath) {
            DB::table('sites')->where('logo_path', $newPath)->update(['logo_path' => $oldPath]);
        }
    }
};
