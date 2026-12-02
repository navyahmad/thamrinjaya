<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const LOGOS = [
        'images/multipack.webp' => 'images/multipack-light.webp',
        'images/hterootopack.webp' => 'images/hterootopack-light.webp',
        'images/maxtech.webp' => 'images/maxtech-light.webp',
        'images/sinarjaya.webp' => 'images/sinarjaya-light.webp',
    ];

    public function up(): void
    {
        foreach (self::LOGOS as $dark => $light) {
            DB::table('sites')->where('logo_path', $dark)->update(['logo_path' => $light]);
        }
    }

    public function down(): void
    {
        foreach (self::LOGOS as $dark => $light) {
            DB::table('sites')->where('logo_path', $light)->update(['logo_path' => $dark]);
        }
    }
};
