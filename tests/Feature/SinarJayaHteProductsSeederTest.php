<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use Database\Seeders\SinarJayaHteProductsSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class SinarJayaHteProductsSeederTest extends TestCase
{
    use DatabaseMigrations;

    public function test_flat_cigarette_packaging_moves_to_sinar_jaya_and_hte_keeps_only_rolls(): void
    {
        $this->seed();
        $hte = Company::where('slug', 'hte-rotopack')->firstOrFail();
        $sinarJaya = Company::where('slug', 'sinar-jaya')->firstOrFail();
        foreach (['Kemasan Rokok Foil (Helium Blue Fans)', 'Tipping Paper Variasi (Helium & ABI)', 'Tipping Paper Roll (Motif Cork)'] as $name) {
            Product::factory()->create(['company_id' => $hte->id, 'name' => $name, 'is_active' => true]);
        }
        Product::factory()->create(['company_id' => $sinarJaya->id, 'name' => 'Splicing Rokok', 'is_active' => true]);

        $this->seed(SinarJayaHteProductsSeeder::class);
        $this->seed(SinarJayaHteProductsSeeder::class);

        $this->assertSame(['Kemasan Rokok Foil (Helium Blue Fans)', 'Tipping Paper Variasi (Helium & ABI)'], Product::where('company_id', $sinarJaya->id)->where('is_active', true)->whereIn('name', ['Kemasan Rokok Foil (Helium Blue Fans)', 'Tipping Paper Variasi (Helium & ABI)'])->orderBy('sort_order')->pluck('name')->all());
        $this->assertSame(['Tipping Paper Roll (Motif Cork)'], Product::where('company_id', $hte->id)->where('name', 'like', '%Tipping%')->pluck('name')->all());
        $this->assertFalse(Product::where('name', 'Splicing Rokok')->firstOrFail()->is_active);

        $this->get(route('company.show', 'sinar-jaya'))->assertOk()->assertSee('Kemasan Rokok Foil')->assertDontSee('Splicing Rokok');
        $this->get(route('company.show', 'hte-rotopack'))->assertOk()->assertSee('Tipping Paper Roll (Motif Cork)')->assertDontSee('Kemasan Rokok Foil');
    }
}
