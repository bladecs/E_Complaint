<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Complaint Akademik')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="min-h-screen bg-[#f5f7fb] text-slate-900">
    @php
        $user = auth()->user();
        $roleCode = $user?->role?->code;
        $dashboardRoute = $user ? route($user->dashboardRouteName()) : route('login');
        $navLinks = match ($roleCode) {
            'pelapor' => [
                ['label' => 'Dashboard', 'route' => 'pelapor.dashboard'],
                ['label' => 'Keluhan Saya', 'route' => 'pelapor.complaints.index'],
                ['label' => 'Buat Keluhan', 'route' => 'pelapor.complaints.create'],
            ],
            'admin_unit' => [
                ['label' => 'Dashboard', 'route' => 'admin-unit.dashboard'],
                ['label' => 'Keluhan Masuk', 'route' => 'admin-unit.complaints.index'],
            ],
            'manajemen' => [
                ['label' => 'Dashboard', 'route' => 'manajemen.dashboard'],
                ['label' => 'Kategori', 'route' => 'master.complaint-categories.index'],
            ],
            'super_admin' => [
                ['label' => 'Dashboard', 'route' => 'super-admin.dashboard'],
                ['label' => 'Keluhan Masuk', 'route' => 'admin-unit.complaints.index'],
                ['label' => 'Analitik', 'route' => 'manajemen.dashboard'],
                ['label' => 'Kategori', 'route' => 'master.complaint-categories.index'],
            ],
            default => [],
        };
    @endphp

    <div class="min-h-screen">
        <header class="border-b border-slate-200 bg-white/95 shadow-sm">
            <div class="mx-auto flex max-w-[1800px] flex-col gap-4 px-4 py-4 lg:flex-row lg:items-center lg:justify-between lg:px-8 2xl:px-12">
                <a href="{{ $dashboardRoute }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-700 text-base font-black text-white">EC</span>
                    <span>
                        <span class="block text-sm font-bold uppercase tracking-[0.2em] text-blue-700">E-Complaint</span>
                        <span class="block text-sm text-slate-500">Layanan Akademik Polman</span>
                    </span>
                </a>

                <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold">
                    @foreach ($navLinks as $link)
                        <a href="{{ route($link['route']) }}"
                            class="rounded-lg px-3 py-2 transition {{ request()->routeIs($link['route']) ? 'bg-blue-700 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">
                            Logout
                        </button>
                    </form>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-[1800px] px-4 py-8 lg:px-8 2xl:px-12">
            <section class="mb-6 rounded-xl bg-gradient-to-r from-blue-800 via-blue-700 to-emerald-600 px-6 py-7 text-white shadow-lg lg:px-8">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-blue-100">@yield('eyebrow', 'Sistem E-Complaint')</p>
                <div class="mt-3 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold">@yield('page_title', 'Dashboard')</h1>
                        <p class="mt-2 max-w-5xl text-sm leading-6 text-blue-50">@yield('page_description', 'Kelola keluhan layanan akademik secara transparan, responsif, dan terdokumentasi.')</p>
                    </div>
                    @hasSection('page_action')
                        <div>@yield('page_action')</div>
                    @endif
                </div>
            </section>

            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</body>

</html>
