<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('sites')->whereNull('company_id')->where('logo_path', 'images/logo.jpeg')->update(['logo_path' => 'images/logo.webp']);
    }

    public function down(): void
    {
        DB::table('sites')->whereNull('company_id')->where('logo_path', 'images/logo.webp')->update(['logo_path' => 'images/logo.jpeg']);
    }
};
