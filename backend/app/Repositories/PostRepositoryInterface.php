<?php
namespace App\Repositories;
use App\Models\Post;
use Illuminate\Support\Collection;

interface PostRepositoryInterface{
    public function getAll(): Collection;
    public function getById(int $id): Post;
    public function withUser(): Collection;
    public function postsCount(): int;
}
