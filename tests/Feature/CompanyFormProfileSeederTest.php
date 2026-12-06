<?php

namespace Tests\Feature;

use App\Models\Company;
use Database\Seeders\CompanyFormProfileSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class CompanyFormProfileSeederTest extends TestCase
{
    use DatabaseMigrations;

    public function test_form_profiles_are_applied_to_a_fresh_install_and_can_be_rerun(): void
    {
        $this->seed();
        $this->seed(CompanyFormProfileSeeder::class);
        $this->seed(CompanyFormProfileSeeder::class);

        $company = Company::where('slug', 'top-printing')->firstOrFail();
        $this->assertNull($company->hours);
        $this->assertSame('boxpackaging.id@gmail.com', $company->email);
        $clients = $company->site->pages()->where('slug', 'home')->firstOrFail()->sections()->where('type', 'clients')->firstOrFail();
        $this->assertFalse($clients->is_active);
        $this->assertSame(0, $clients->items()->count());

        $this->get(route('company.show', 'multipack'))->assertOk()
            ->assertSee('Super Team, Satu Tekad, Utamakan Kualitas.')
            ->assertSee('400.000')
            ->assertDontSee('PT. Guntner Indonesia')
            ->assertSee('id="cluster-about-us-vision-mission"', false)
            ->assertDontSee('Logo belum tersedia');
    }
}
