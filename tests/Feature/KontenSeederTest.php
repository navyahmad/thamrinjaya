<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Inquiry;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\KontenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class KontenSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_replaces_content_and_keeps_users_and_inquiries(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create();
        $inquiry = Inquiry::create([
            'company_id' => Company::firstOrFail()->id, 'name' => 'Budi', 'email' => 'budi@example.com',
            'subject' => 'Tanya', 'message' => 'Pesan dari pengunjung.',
        ]);
        $data = json_decode(File::get(database_path('data/konten.json')), true);

        $this->seed(KontenSeeder::class);
        $this->seed(KontenSeeder::class);

        foreach (KontenSeeder::TABLES as $table) {
            $this->assertSame(count($data[$table]), DB::table($table)->count(), $table);
        }
        $this->assertModelExists($user);
        $this->assertModelExists($inquiry);
        $this->get('/')->assertOk()->assertSee('images/clients/', false);
        $this->get('/multipack')->assertOk()->assertSee('Karton Air Mineral');
    }
}
