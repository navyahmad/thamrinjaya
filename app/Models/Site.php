<?php

namespace App\Models;

use App\Actions\Cms\ContentRegistry;
use App\Actions\Cms\ContentRules;
use App\Actions\Cms\MediaManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Site extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'slug', 'name', 'logo_path', 'logo_alt', 'favicon_path', 'template_key', 'primary_color', 'secondary_color', 'font_family', 'theme_settings', 'footer_description', 'copyright_text', 'social_links', 'seo_title', 'seo_description', 'contact_details', 'is_active'];

    protected function casts(): array
    {
        return [
            'theme_settings' => 'array',
            'social_links' => 'array',
            'contact_details' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Site $site): void {
            ContentRules::immutable($site, 'company_id');
            ContentRules::immutable($site, 'slug');
            ContentRules::validateSlug($site->slug);
            if (($site->company_id === null) !== ($site->slug === 'group')) {
                throw ValidationException::withMessages(['slug' => 'Holding harus menggunakan identitas group; identitas ini tidak untuk anak perusahaan.']);
            }
            ContentRegistry::validateSite($site);
        });
        static::deleting(function (Site $site): void {
            if ($site->company_id === null) {
                throw ValidationException::withMessages(['site' => 'Situs holding tidak dapat dihapus.']);
            }
        });
    }

    public function resolvedName(): string
    {
        return $this->company?->name ?? $this->name;
    }

    /** Every public site uses the light surface; logos are stored in light-background variants. */
    public function appearance(): string
    {
        return 'light';
    }

    public function resolvedSlug(): string
    {
        return $this->company?->slug ?? $this->slug;
    }

    /** Resolve the browser tab icon, falling back from custom favicon to site logo or group logo. */
    public function faviconUrl(): string
    {
        return MediaManager::url($this->favicon_path ?: $this->logo_path) ?? asset('images/logo.webp');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class)->orderBy('sort_order')->orderBy('id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Subsidiary contact information has a single source of truth in companies. */
    public function resolvedContactDetails(): array
    {
        return $this->company
            ? $this->company->only(['email', 'phone', 'whatsapp', 'hours', 'address', 'map_query'])
            : ($this->contact_details ?? []);
    }
}
