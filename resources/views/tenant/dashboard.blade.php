<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard - {{ tenant('id') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <main class="mx-auto max-w-6xl px-6 py-10">
        <header class="mb-8 rounded-3xl border border-white/10 bg-white/5 p-8">
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Creator dashboard</p>
            <h1 class="mt-3 text-4xl font-bold">{{ $settings->blog_name }}</h1>
            <p class="mt-3 max-w-2xl text-slate-300">
                From here you can create, edit, and delete the posts that belong to this blog.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('tenant.blog') }}" class="rounded-2xl bg-cyan-400 px-4 py-2 font-semibold text-slate-950">View public blog</a>
                <a href="{{ route('tenant.settings') }}" class="rounded-2xl border border-white/10 px-4 py-2 font-semibold text-white">Blog settings</a>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-8 lg:grid-cols-[1fr_1.1fr]">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-semibold">Create a post</h2>
                <p class="mt-2 text-sm text-slate-400">Start with the basics. Later you can add categories, tags, and a better editor.</p>

                <form class="mt-6 space-y-4" method="POST" action="{{ route('tenant.posts.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-200" for="title">Title</label>
                        <input id="title" name="title" value="{{ old('title') }}" required class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white" placeholder="My first post">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-200" for="category">Category</label>
                        <input id="category" name="category" value="{{ old('category') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white" placeholder="Tech, Travel, Life">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-200" for="excerpt">Excerpt</label>
                        <input id="excerpt" name="excerpt" value="{{ old('excerpt') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white" placeholder="Short summary of the post">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-200" for="content">Content</label>
                        <textarea id="content" name="content" rows="8" required class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white" placeholder="Write your post here...">{{ old('content') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-200" for="cover_image">Cover image</label>
                        <input id="cover_image" name="cover_image" type="file" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
                    </div>

                    <button type="submit" class="rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950">Save post</button>
                </form>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <h2 class="text-2xl font-semibold">Your posts</h2>
                <p class="mt-2 text-sm text-slate-400">These are the posts stored only for this tenant.</p>

                <div class="mt-6 space-y-4">
                    @forelse ($posts as $post)
                        <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-white">{{ $post->title }}</h3>
                                    @if ($post->category)
                                        <p class="mt-1 text-sm text-cyan-300">{{ $post->category }}</p>
                                    @endif
                                    @if ($post->excerpt)
                                        <p class="mt-2 text-sm text-slate-300">{{ $post->excerpt }}</p>
                                    @endif
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('tenant.posts.edit', $post) }}" class="rounded-xl border border-white/10 px-3 py-2 text-sm">Edit</a>
                                    <form method="POST" action="{{ route('tenant.posts.destroy', $post) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-rose-400/30 px-3 py-2 text-sm text-rose-200">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/15 p-6 text-slate-400">
                            You do not have any posts yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
</body>
</html>
