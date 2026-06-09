<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Blog settings - {{ $settings->blog_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <main class="mx-auto max-w-4xl px-6 py-10">
        <header class="mb-8">
            <a href="{{ route('tenant.dashboard') }}" class="text-sm text-cyan-300">Back to dashboard</a>
            <h1 class="mt-3 text-4xl font-bold">Blog settings</h1>
            <p class="mt-3 text-slate-400">This is where the blog gets its identity: name, bio, avatar and colors.</p>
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

        <form class="space-y-4 rounded-3xl border border-white/10 bg-white/5 p-6" method="POST" action="{{ route('tenant.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium" for="blog_name">Blog name</label>
                <input id="blog_name" name="blog_name" value="{{ old('blog_name', $settings->blog_name) }}" required class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="3" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">{{ old('bio', $settings->bio) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="avatar">Avatar</label>
                <input id="avatar" name="avatar" type="file" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
                @if ($settings->avatar_path)
                    <p class="mt-2 text-sm text-slate-400">Current avatar:</p>
                    <img src="{{ asset('storage/' . $settings->avatar_path) }}" alt="Avatar" class="mt-2 h-20 w-20 rounded-full object-cover">
                @endif
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium" for="background_color">Background</label>
                    <input id="background_color" name="background_color" type="color" value="{{ old('background_color', $settings->background_color) }}" class="h-12 w-full rounded-2xl border border-white/10 bg-slate-900 px-2 py-2">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium" for="text_color">Text</label>
                    <input id="text_color" name="text_color" type="color" value="{{ old('text_color', $settings->text_color) }}" class="h-12 w-full rounded-2xl border border-white/10 bg-slate-900 px-2 py-2">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium" for="accent_color">Accent</label>
                    <input id="accent_color" name="accent_color" type="color" value="{{ old('accent_color', $settings->accent_color) }}" class="h-12 w-full rounded-2xl border border-white/10 bg-slate-900 px-2 py-2">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium" for="font_family">Font</label>
                <select id="font_family" name="font_family" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white">
                    @foreach ($fonts as $key => $label)
                        <option value="{{ $key }}" @selected(old('font_family', $settings->font_family) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950">Save settings</button>
        </form>
    </main>
</body>
</html>
