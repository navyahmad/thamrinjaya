<?php

use App\Models\Service;
use App\Models\Site;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $group = Site::whereNull('company_id')->first();
        $menu = $group?->menus()->where('key', 'header')->first();
        if (! $menu) {
            return;
        }

        $menu->items()->whereNotNull('parent_id')->delete();
        $menu->items()->whereIn('key', ['home', 'about-us', 'services', 'contact'])->delete();

        foreach (Service::orderBy('sort_order')->orderBy('id')->get() as $index => $service) {
            $menu->items()->updateOrCreate(['key' => 'service-'.$service->slug], [
                'service_id' => $service->id, 'label' => $service->name, 'type' => 'mega_menu',
                'is_active' => true, 'sort_order' => $index + 1, 'parent_id' => null, 'page_id' => null,
            ]);
        }

        $group->pages()->where('slug', 'home')->first()?->sections()->where('key', 'services')->update(['is_active' => false]);
    }

    public function down(): void {}
};
