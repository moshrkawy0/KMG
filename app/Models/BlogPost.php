<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasFactory;

    protected $fillable = [
        // قديم
        'title',
        'slug',
        'excerpt',
        'body',
        'featured_image',
        'is_published',
        'published_at',

        // جديد: متعدد اللغات
        'title_en',
        'title_ar',
        'excerpt_en',
        'excerpt_ar',
        'body_en',
        'body_ar',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (BlogPost $post) {
            // مصدر العنوان للـ slug
            $sourceTitle = $post->title_en ?? $post->title_ar ?? $post->title ?? '';

            if (! $post->slug && $sourceTitle) {
                $post->slug = static::generateUniqueSlug($sourceTitle);
            }

            // تعبئة العنوان القديم من EN لو فاضي
            if (! $post->title && $post->title_en) {
                $post->title = $post->title_en;
            }

            // تعبئة body القديم من EN لو فاضي
            if (! $post->body && $post->body_en) {
                $post->body = $post->body_en;
            }
        });

        static::updating(function (BlogPost $post) {
            if ($post->isDirty(['title', 'title_en', 'title_ar']) && ! $post->slug) {
                $sourceTitle = $post->title_en ?? $post->title_ar ?? $post->title ?? '';
                $post->slug = static::generateUniqueSlug($sourceTitle, $post->id);
            }

            if ($post->isDirty('title_en') && ! $post->title) {
                $post->title = $post->title_en;
            }

            if ($post->isDirty('body_en') && ! $post->body) {
                $post->body = $post->body_en;
            }
        });
    }

    protected static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug     = Str::slug($title);
        $original = $slug;
        $count    = 2;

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

    // سكوب المقالات المنشورة
 public function scopePublished($query)
{
    return $query->where('is_published', true);
}

}
