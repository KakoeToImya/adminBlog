<?php

namespace Database\Factories;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Post::class;
    public function definition(): array
    {
        return [
            'title' => 'Тестовый пост',
            'content' => 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
            'published_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => null,
            'deleted_at' => null,
            'author_name' => 'Автор',
        ];
    }
}
