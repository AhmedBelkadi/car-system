<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition()
    {
        $title = $this->faker->unique()->sentence(6, true);
        $content = $this->faker->paragraphs(5, true);
        
        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => $content,
            'excerpt' => $this->faker->paragraph(),
            'image' => 'blog/post-' . $this->faker->numberBetween(1, 5) . '.jpg',
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'meta_title' => $title . ' | ' . config('app.name'),
            'meta_description' => $this->faker->text(160),
            'meta_keywords' => implode(', ', $this->faker->words(5)),
            'is_published' => true,
        ];
    }
} 