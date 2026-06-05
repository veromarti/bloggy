<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create tenant user</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center px-6 py-12">
        <div class="grid w-full gap-8 lg:grid-cols-[1.1fr_0.9fr]">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-2xl shadow-cyan-950/30 backdrop-blur">
                <p class="text-sm font-medium uppercase tracking-[0.35em] text-cyan-300">Multitenant demo</p>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight text-white">Create a user for any tenant</h1>
                <p class="mt-4 max-w-xl text-base leading-7 text-slate-300">
                    Enter a tenant id, and if it does not exist yet the app will create it for you before saving the user inside that tenant context.
                </p>

                @if (session('success'))
                    <div class="mt-6 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-8 space-y-5" method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div>
                        <label for="tenant_id" class="mb-2 block text-sm font-medium text-slate-200">Tenant id</label>
                        <input
                            id="tenant_id"
                            name="tenant_id"
                            value="{{ old('tenant_id') }}"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-slate-500 focus:border-cyan-400"
                            placeholder="Example: vmc"
                        >
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-medium text-slate-200">Name</label>
                            <input
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-slate-500 focus:border-cyan-400"
                                placeholder="Jane Doe"
                            >
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-slate-500 focus:border-cyan-400"
                                placeholder="jane@example.com"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-3 text-white outline-none ring-0 transition placeholder:text-slate-500 focus:border-cyan-400"
                            placeholder="At least 8 characters"
                        >
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300"
                    >
                        Create user
                    </button>
                </form>
            </section>

            <aside class="rounded-3xl border border-white/10 bg-slate-900/70 p-8">
                <h2 class="text-lg font-semibold text-white">Existing tenants</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">
                    These are the tenant ids already stored in the app.
                </p>

                <div class="mt-6 space-y-3">
                    @forelse ($tenants as $tenant)
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200">
                            {{ $tenant->id }}
                        </div>
                    @empty
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300">
                            No tenants yet. Type a new tenant id in the form to create the first one.
                        </div>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</body>
</html>
