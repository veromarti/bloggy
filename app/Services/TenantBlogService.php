<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class TenantBlogService
{
    public function listPosts(): Collection
    {
        return Post::query()->latest()->get();
    }

    public function createPost(array $data): Post
    {
        return Post::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(6)),
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'cover_image' => $this->storeCoverImage($data['cover_image'] ?? null),
        ]);
    }

    public function updatePost(Post $post, array $data): Post
    {
        $post->fill([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(6)),
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
        ]);

        if (array_key_exists('cover_image', $data)) {
            $coverImagePath = $this->storeCoverImage($data['cover_image']);

            if ($coverImagePath !== null) {
                $post->cover_image = $coverImagePath;
            }
        }

        $post->save();

        return $post;
    }

    public function deletePost(Post $post): void
    {
        $post->delete();
    }

    private function storeCoverImage(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('covers', 'public');
    }
}
