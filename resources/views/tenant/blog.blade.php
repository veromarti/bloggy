<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $settings->blog_name }} - Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $fontMap = [
        'system' => 'ui-sans-serif, system-ui, sans-serif',
        'serif' => 'ui-serif, Georgia, Cambria, "Times New Roman", serif',
        'mono' => 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace',
    ];
    $fontFamily = $fontMap[$settings->font_family] ?? $fontMap['system'];
@endphp
<body class="min-h-screen" style="background-color: {{ $settings->background_color }}; color: {{ $settings->text_color }}; font-family: {{ $fontFamily }};">
    <main class="mx-auto max-w-5xl px-6 py-10">
        <header class="mb-10 rounded-3xl px-8 py-10 text-white" style="background-color: {{ $settings->accent_color }};">
            <div class="flex flex-col gap-6 md:flex-row md:items-center">
                @if ($settings->avatar_path)
                    <img src="{{ asset('storage/' . $settings->avatar_path) }}" alt="Avatar" class="h-20 w-20 rounded-full object-cover ring-4 ring-white/30">
                @endif
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-white/80">Public blog</p>
                    <h1 class="mt-3 text-4xl font-bold">{{ $settings->blog_name }}</h1>
                    @if ($settings->bio)
                        <p class="mt-3 max-w-2xl text-white/85">{{ $settings->bio }}</p>
                    @endif
                </div>
            </div>

            <a href="{{ route('tenant.dashboard') }}" class="mt-6 inline-block rounded-2xl bg-white px-4 py-2 font-semibold" style="color: {{ $settings->accent_color }};">
                Go to dashboard
            </a>
        </header>

        <section class="space-y-6">
            @forelse ($posts as $post)
                <article class="overflow-hidden rounded-3xl bg-white shadow-sm" style="border: 1px solid {{ $settings->accent_color }}22;">
                    @if ($post->cover_image)
                        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="h-64 w-full object-cover">
                    @endif

                    <div class="p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold uppercase tracking-[0.2em]" style="color: {{ $settings->accent_color }};">
                            @if ($post->category)
                                <span class="rounded-full px-3 py-1" style="background-color: {{ $settings->accent_color }}22;">{{ $post->category }}</span>
                            @endif
                            <span>Post</span>
                        </div>

                        <h2 class="mt-4 text-2xl font-bold" style="color: {{ $settings->text_color }};">{{ $post->title }}</h2>

                        @if ($post->excerpt)
                            <p class="mt-3" style="color: {{ $settings->text_color }}cc;">{{ $post->excerpt }}</p>
                        @endif

                        <div class="mt-5 whitespace-pre-line" style="color: {{ $settings->text_color }};">
                            {{ $post->content }}
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    No posts yet. Go to the dashboard and create the first one.
                </div>
            @endforelse
        </section>
    </main>
</body>
</html>
