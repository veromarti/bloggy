<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdateBlogSettingsRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Services\TenantBlogService;
use App\Services\TenantSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TenantBlogController extends Controller
{
    public function __construct(
        private readonly TenantBlogService $blogService,
        private readonly TenantSettingsService $settingsService
    ) {
    }

    public function show(): View
    {
        return view('tenant.blog', [
            'posts' => $this->blogService->listPosts(),
            'settings' => $this->settingsService->getSettings(),
        ]);
    }

    public function dashboard(): View
    {
        return view('tenant.dashboard', [
            'posts' => $this->blogService->listPosts(),
            'settings' => $this->settingsService->getSettings(),
        ]);
    }

    public function settings(): View
    {
        return view('tenant.settings', [
            'settings' => $this->settingsService->getSettings(),
            'fonts' => $this->settingsService->availableFonts(),
        ]);
    }

    public function updateSettings(UpdateBlogSettingsRequest $request): RedirectResponse
    {
        $this->settingsService->updateSettings(array_merge($request->validated(), [
            'avatar' => $request->file('avatar'),
        ]));

        return back()->with('success', 'Blog settings updated successfully.');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->blogService->createPost(array_merge($request->validated(), [
            'cover_image' => $request->file('cover_image'),
        ]));

        return back()->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        return view('tenant.edit-post', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->blogService->updatePost($post, array_merge($request->validated(), [
            'cover_image' => $request->file('cover_image'),
        ]));

        return redirect()->route('tenant.dashboard')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->blogService->deletePost($post);

        return back()->with('success', 'Post deleted successfully.');
    }
}
