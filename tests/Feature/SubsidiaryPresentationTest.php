<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\SectionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SubsidiaryPresentationTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['multipack'])]
    #[TestWith(['hte-rotopack'])]
    #[TestWith(['maxtech'])]
    #[TestWith(['sinar-jaya'])]
    #[TestWith(['top-printing'])]
    public function test_shared_layout_renders_product_carousel_and_process_icons(string $slug): void
    {
        $this->seed();

        $this->get(route('company.show', $slug))
            ->assertSee('data-catalog-track', false)
            ->assertSee('data-catalog-controls', false)
            ->assertSee('aria-label="Produk sebelumnya"', false)
            ->assertSee('aria-label="Produk berikutnya"', false)
            ->assertSee('cms-process-icon', false);
    }

    #[TestWith(['multipack'])]
    #[TestWith(['hte-rotopack'])]
    #[TestWith(['maxtech'])]
    #[TestWith(['sinar-jaya'])]
    #[TestWith(['top-printing'])]
    public function test_shared_layout_preserves_brand_content_and_navigation(string $slug): void
    {
        $this->seed();
        $company = Company::where('slug', $slug)->firstOrFail();
        $site = $company->site;
        $brand = $site->getAttributes();
        $home = $site->pages()->where('slug', 'home')->firstOrFail();
        $hero = $home->sections()->where('key', 'hero')->firstOrFail();
        SectionItem::factory()->for($hero, 'section')->create(['title' => 'Slide tambahan uji', 'sort_order' => 2]);
        $company->products()->firstOrFail()->update(['image_path' => 'media/images/'.$slug.'-product.png']);
        $step = $company->processSteps()->firstOrFail();
        $step->update(['image_path' => 'media/images/'.$slug.'-process.png', 'image_alt' => 'Foto proses <uji>']);

        $response = $this->get(route('company.show', $slug))->assertOk()
            ->assertSee('theme-'.$slug.' layout-subsidiary', false)
            ->assertSee('--red:#6d28d9', false)
            ->assertSee('--brand-secondary:'.$site->secondary_color, false)
            ->assertSee($site->logo_path, false)
            ->assertSee('gp-group-grid', false)->assertDontSee('data-unit-grid', false)
            ->assertSee('data-carousel-controls', false)->assertSee('Slide tambahan uji')
            ->assertSee('Foto belum tersedia')->assertSee('Foto proses <uji>')
            ->assertSee('Contoh proses, belum diverifikasi sebagai proses resmi.')
            ->assertSee('/storage/media/images/'.$slug.'-process.png', false)
            ->assertSee('gp-product-detail-image', false)
            ->assertSee('href="'.route('company.show', $slug).'#cluster-contact-contact"', false)
            ->assertDontSee('id="cluster-home-clients"', false)
            ->assertSeeInOrder(['id="cluster-home"', 'id="cluster-about-us"', 'id="cluster-service"', 'id="cluster-service-products"', 'id="cluster-service-process"', 'id="cluster-contact"'], false);
        $this->assertSame(2, substr_count($response->getContent(), 'src="'.url('/storage/media/images/'.$slug.'-product.png').'"'));
        preg_match_all('/\bid="([^"]+)"/', $response->getContent(), $ids);
        $this->assertSame($ids[1], array_values(array_unique($ids[1])));
        $this->assertSame($brand, $site->fresh()->getAttributes());
        $this->get(route('company.page', [$slug, 'services']))
            ->assertRedirect(route('company.show', $slug).'#cluster-service');

        $step->update(['is_active' => false]);
        $this->get(route('company.show', $slug))->assertDontSee('/storage/media/images/'.$slug.'-process.png', false);
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.sites.pages.preview', [$site, $home]))
            ->assertSee('/storage/media/images/'.$slug.'-process.png', false)
            ->assertSee('layout-subsidiary', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertDontSee('class="inquiry-form"', false);
    }

    public function test_group_cards_display_submitted_logo_files_without_image_outline(): void
    {
        $this->seed();

        $logoPaths = [
            'multipack' => 'images/multipack-light.png',
            'hte-rotopack' => 'images/hterootopack-light.png',
            'maxtech' => 'images/maxtech-light.png',
            'sinar-jaya' => 'images/sinarjaya-light.png',
        ];

        foreach ($logoPaths as $slug => $logoPath) {
            Company::where('slug', $slug)->firstOrFail()->site->update(['logo_path' => $logoPath]);
        }

        $response = $this->get(route('company.show', 'multipack'))->assertOk();

        foreach ($logoPaths as $logoPath) {
            $response->assertSee('src="'.asset($logoPath).'"', false);
        }

        $response->assertDontSee('has-black-outline', false);
    }

    public function test_client_section_is_never_rendered_on_subsidiary_pages(): void
    {
        $this->seed();
        $site = Company::where('slug', 'multipack')->firstOrFail()->site;
        $section = $site->pages->flatMap->sections->firstWhere('type', 'clients');
        $section->update(['is_active' => true, 'title' => 'Mitra & Pelanggan Utama']);
        SectionItem::factory()->for($section, 'section')->create(['title' => 'Klien tersembunyi', 'image_path' => null]);

        $this->get(route('company.show', 'multipack'))->assertOk()
            ->assertDontSee('Klien tersembunyi')->assertDontSee('Mitra &amp; Pelanggan Utama', false)->assertDontSee('cms-section-clients', false);
    }

    public function test_optional_content_uses_shared_components_and_stays_in_its_own_company(): void
    {
        $this->seed();
        $site = Company::where('slug', 'hte-rotopack')->firstOrFail()->site;
        foreach (['capacity', 'csr', 'vision_mission', 'certifications'] as $type) {
            $section = $site->pages->flatMap->sections->firstWhere('type', $type);
            $section->update(['is_active' => true]);
            SectionItem::factory()->for($section, 'section')->create([
                'title' => 'Konten khusus HTE '.$type, 'image_path' => null, 'file_path' => null,
                'key' => 'vision', 'value' => '100',
            ]);
        }

        $response = $this->get(route('company.show', 'hte-rotopack'))->assertOk();
        foreach (['capacity', 'csr', 'vision_mission', 'certifications'] as $type) {
            $response->assertSee('gp-items-'.$type, false)->assertSee('Konten khusus HTE '.$type);
        }
        $response->assertDontSee('Logo belum tersedia')->assertSee('Dokumentasi belum tersedia')->assertSee('Dokumen belum tersedia');
        $this->get(route('company.show', 'multipack'))->assertDontSee('Konten khusus HTE');
        $homeResponse = $this->get('/')->assertOk()->assertSee('data-unit-grid', false)
            ->assertDontSee('layout-subsidiary', false)->assertDontSee('gp-group-grid', false);
        $this->assertSame(6, substr_count($homeResponse->getContent(), 'class="pg-logo'));
        $this->assertSame(4, substr_count($homeResponse->getContent(), 'has-larger-artwork'));
    }
}
