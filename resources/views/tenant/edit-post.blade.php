<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit post - {{ tenant('id') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <main class="mx-auto max-w-3xl px-6 py-10">
        <header class="mb-8">
            <a href="{{ route('tenant.dashboard') }}" class="text-sm text-cyan-300">Back to dashboard</a>
            <h1 class="mt-3 text-4xl font-bold">Edit post</h1>
        </header>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="space-y-4 rounded-3xl border border-white/10 bg-white/5 p-6" method="POST" action="{{ route('tenant.posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium" for="title">Title</label>
                <input id="title" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="category">Category</label>
                <input id="category" name="category" value="{{ old('category', $post->category) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="excerpt">Excerpt</label>
                <input id="excerpt" name="excerpt" value="{{ old('excerpt', $post->excerpt) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="content">Content</label>
                <textarea id="content" name="content" rows="10" required class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">{{ old('content', $post->content) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="cover_image">Replace cover image</label>
                <input id="cover_image" name="cover_image" type="file" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
            </div>

            <button type="submit" class="rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950">Update post</button>
        </form>
    </main>
</body>
</html>
