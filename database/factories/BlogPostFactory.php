<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BlogPostFactory extends Factory
{
    protected $model = BlogPost::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(5, true);

        return [
            'title'          => $title,
            'slug'           => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'excerpt'        => $this->faker->sentence(20),
            'body'           => $this->faker->paragraphs(5, true),
            // صورة placeholder (ينفع تغيره لاحقاً لمسار من عندك)
            'featured_image' => 'https://picsum.photos/seed/' . $this->faker->unique()->word . '/800/480',
            'is_published'   => true,
            'published_at'   => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
