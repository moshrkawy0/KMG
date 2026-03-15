<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Branch extends Model
{
    protected $fillable = [
        // قديم
        'name',
        'slug',
        'city',
        'country',
        'address',
        'latitude',
        'longitude',
        'cover_image_path',
        'hero_image_path',
        'is_active',
        'sort_order',

        // جديد: متعدد اللغات
        'name_en',
        'name_ar',
        'city_en',
        'city_ar',
        'country_en',
        'country_ar',
        'address_en',
        'address_ar',

        // Hero & labels
        'page_title_en',
        'page_title_ar',
        'hero_title_en',
        'hero_title_ar',
        'hero_subtitle_en',
        'hero_subtitle_ar',
        'hero_description_en',
        'hero_description_ar',
        'branches_label_en',
        'branches_label_ar',
        'details_label_en',
        'details_label_ar',
        'team_label_en',
        'team_label_ar',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'latitude'   => 'float',
        'longitude'  => 'float',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Branch $branch) {
            $nameForSlug = $branch->name_en ?? $branch->name ?? '';
            $branch->slug = $branch->generateUniqueSlug($nameForSlug);
        });

        static::updating(function (Branch $branch) {
            if ($branch->isDirty('name') || $branch->isDirty('name_en')) {
                $nameForSlug = $branch->name_en ?? $branch->name ?? '';
                $branch->slug = $branch->generateUniqueSlug($nameForSlug, $branch->id);
            }
        });
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // Relationships
    public function contacts()
    {
        return $this->hasMany(BranchContact::class)->orderBy('sort_order');
    }

    public function teamMembers()
    {
        return $this->hasMany(BranchTeamMember::class)->orderBy('sort_order');
    }

    // Accessors
    public function getMapUrlAttribute(): ?string
    {
        if ($this->latitude && $this->longitude) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }

        return null;
    }

    // ✅ قديم — للتوافق مع أي كود legacy
    public function getFullLocationAttribute(): string
    {
        return implode(', ', array_filter([$this->city, $this->country]));
    }

    // ✅ جديد — اللي الـ Blade بيطلبه
    public function getFullLocationEnAttribute(): string
    {
        return implode(', ', array_filter([
            $this->city_en,
            $this->country_en,
        ]));
    }

    public function getFullLocationArAttribute(): string
    {
        return implode(', ', array_filter([
            $this->city_ar,
            $this->country_ar,
        ]));
    }
}
