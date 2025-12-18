<?php
namespace App\Repositories;

use App\Models\Post;
use Illuminate\Support\Collection;

class PostRepository implements PostRepositoryInterface{
    public function getAll(): Collection{
        return Post::all();
    }
    public function getById(int $id): Collection{
        return Post::findOrFail($id);
    }

    public function withUser(): Collection
    {
        return Post::with(['user'])->latest()->get();
    }

    public function postsCount(): int{
        return Post::count();
    }
}
