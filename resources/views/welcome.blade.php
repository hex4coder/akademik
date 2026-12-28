<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Aplikasi Akademik Sekolah') }}</title>
        <meta name="description" content="Aplikasi manajemen akademik sekolah untuk admin dan guru: data master, kelas, jadwal, kehadiran, penilaian, dan laporan.">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @fonts
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            @fonts
            <style>
                :root {
                    --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                    --amber-50: oklch(0.987 0.022 95.277);
                    --amber-100: oklch(0.962 0.059 95.617);
                    --amber-200: oklch(0.924 0.12 95.746);
                    --amber-500: oklch(0.769 0.188 70.08);
                    --amber-600: oklch(0.666 0.179 58.318);
                    --amber-700: oklch(0.555 0.163 48.998);
                    --amber-800: oklch(0.473 0.137 46.201);
                    --gray-50: oklch(0.985 0.002 247.839);
                    --gray-100: oklch(0.967 0.003 264.542);
                    --gray-200: oklch(0.928 0.006 264.531);
                    --gray-500: oklch(0.551 0.027 264.364);
                    --gray-600: oklch(0.446 0.03 256.802);
                    --gray-900: oklch(0.21 0.034 264.665);
                    --gray-950: oklch(0.13 0.028 261.692);
                }
                * { box-sizing: border-box; }
                body { margin: 0; font-family: var(--font-sans); background: var(--gray-50); color: var(--gray-950); line-height: 1.5; }
                a { color: inherit; text-decoration: none; }
                .wrap { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
                .topbar { background: #fff; border-bottom: 1px solid var(--gray-200); }
                .topbar-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 0; }
                .brand { display: flex; align-items: center; gap: 12px; font-weight: 600; }
                .brand-mark { width: 38px; height: 38px; border-radius: 8px; background: var(--amber-500); color: #fff; display: grid; place-items: center; box-shadow: 0 1px 2px rgba(0,0,0,.06); }
                .brand small { display: block; font-size: 12px; color: var(--gray-500); font-weight: 400; }
                .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; border: 1px solid transparent; transition: background .15s, border-color .15s; }
                .btn-primary { background: var(--amber-600); color: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.06); }
                .btn-primary:hover { background: var(--amber-700); }
                .btn-secondary { background: #fff; border-color: var(--gray-200); color: var(--gray-900); box-shadow: 0 1px 2px rgba(0,0,0,.04); }
                .btn-secondary:hover { background: var(--gray-50); }
                .hero { display: grid; grid-template-columns: 1.1fr .9fr; gap: 32px; align-items: center; padding: 48px 0; }
                .badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 999px; background: var(--amber-50); color: var(--amber-800); border: 1px solid var(--amber-200); font-size: 13px; font-weight: 500; }
                .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--amber-500); }
                h1 { margin: 18px 0 0; font-size: clamp(32px, 4.5vw, 48px); line-height: 1.1; letter-spacing: -.025em; font-weight: 700; }
                .lead { margin: 18px 0 0; font-size: 17px; color: var(--gray-600); max-width: 620px; }
                .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
                .note { margin-top: 16px; font-size: 13px; color: var(--gray-500); }
                .note strong { color: var(--gray-900); font-weight: 600; }
                .card { background: #fff; border: 1px solid var(--gray-200); border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
                .panel { padding: 20px; }
                .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding-bottom: 16px; border-bottom: 1px solid var(--gray-200); margin-bottom: 16px; }
                .panel-title { font-weight: 600; font-size: 15px; }
                .panel-title span { display: block; font-size: 12px; color: var(--gray-500); font-weight: 400; margin-top: 2px; }
                .pill { padding: 5px 10px; border-radius: 999px; background: var(--amber-50); color: var(--amber-800); font-size: 12px; font-weight: 600; border: 1px solid var(--amber-200); }
                .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
                .stat { padding: 14px; border: 1px solid var(--gray-200); border-radius: 10px; background: var(--gray-50); }
                .stat-label { font-size: 12px; color: var(--gray-500); }
                .stat-value { font-size: 18px; font-weight: 600; margin-top: 4px; }
                .stat-meta { font-size: 12px; color: var(--gray-500); margin-top: 4px; }
                .rows { display: grid; gap: 10px; margin-top: 14px; }
                .row { display: flex; gap: 12px; align-items: flex-start; padding: 12px; border: 1px solid var(--gray-200); border-radius: 10px; }
                .row-icon { width: 30px; height: 30px; border-radius: 8px; background: var(--amber-50); color: var(--amber-700); border: 1px solid var(--amber-200); display: grid; place-items: center; font-size: 12px; font-weight: 600; flex: 0 0 auto; }
                .row strong { display: block; font-size: 13px; font-weight: 600; }
                .row span { display: block; font-size: 12px; color: var(--gray-500); margin-top: 2px; }
                .section { padding: 12px 0 36px; }
                .section h2 { margin: 0; font-size: 26px; letter-spacing: -.02em; font-weight: 700; }
                .section .desc { margin: 8px 0 20px; color: var(--gray-600); max-width: 680px; }
                .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
                .feature { padding: 22px; }
                .feature-icon { width: 40px; height: 40px; border-radius: 10px; background: var(--amber-50); color: var(--amber-700); border: 1px solid var(--amber-200); display: grid; place-items: center; font-weight: 600; margin-bottom: 14px; }
                .feature h3 { margin: 0 0 6px; font-size: 16px; font-weight: 600; }
                .feature p { margin: 0; font-size: 14px; color: var(--gray-600); }
                .roles { margin-top: 18px; padding: 18px 22px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; }
                .roles p { margin: 0; font-size: 14px; color: var(--gray-600); }
                .roles strong { color: var(--gray-950); }
                .role-list { display: flex; flex-wrap: wrap; gap: 8px; }
                .role { padding: 6px 12px; border-radius: 8px; background: var(--gray-50); border: 1px solid var(--gray-200); font-size: 12px; font-weight: 500; }
                .cta { margin: 18px 0 32px; padding: 28px; background: var(--amber-600); border-color: var(--amber-600); color: #fff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; }
                .cta h2 { margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -.02em; }
                .cta p { margin: 6px 0 0; color: rgba(255,255,255,.85); max-width: 620px; font-size: 14px; }
                .cta .btn { background: #fff; color: var(--amber-800); }
                .cta .btn:hover { background: var(--amber-50); }
                footer { padding: 0 0 32px; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 12px; font-size: 13px; color: var(--gray-500); }
                @media (max-width: 960px) { .hero { grid-template-columns: 1fr; } .grid { grid-template-columns: 1fr; } }
                @media (max-width: 640px) { .wrap { width: calc(100% - 32px); } .topbar-inner { flex-direction: column; align-items: flex-start; } .actions { flex-direction: column; } .stats { grid-template-columns: 1fr; } }
                @media (prefers-color-scheme: dark) {
                    :root { color-scheme: dark; }
                    body { background: var(--gray-950); color: #fff; }
                    .topbar, .card, .btn-secondary { background: var(--gray-900); border-color: rgba(255,255,255,.1); }
                    .panel-head, .stat, .row, .role { background: var(--gray-900); border-color: rgba(255,255,255,.1); }
                    .btn-secondary, .note strong, .roles strong { color: #fff; }
                    .lead, .desc, .note, .stat-label, .stat-meta, .row span, .feature p, .roles p, footer { color: var(--gray-400, oklch(0.705 0.015 286.067)); }
                }
            </style>
        @endif
    </head>
    <body class="min-h-screen bg-gray-50 font-sans text-gray-950 antialiased dark:bg-gray-950 dark:text-white">
        <header class="border-b border-gray-200 bg-white/85 backdrop-blur dark:border-white/10 dark:bg-gray-900/85">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="grid h-10 w-10 place-items-center rounded-lg bg-amber-500 text-white shadow-sm" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3 2 8l10 5 10-5-10-5Z" />
                            <path d="M6 10.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5" />
                            <path d="M22 8v6" />
                        </svg>
                    </div>
                    <div class="text-sm font-semibold">
                        {{ config('app.name', 'Aplikasi Akademik Sekolah') }}
                        <span class="block text-xs font-normal text-gray-500 dark:text-gray-400">Manajemen akademik satu sekolah</span>
                    </div>
                </div>
                <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500/50">
                    Masuk ke Panel
                </a>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl px-6">
            <section class="grid items-center gap-8 py-10 lg:grid-cols-[1.1fr_0.9fr] lg:py-14">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        Sistem akademik untuk admin &amp; guru
                    </span>
                    <h1 class="mt-5 text-4xl font-bold tracking-tight text-gray-950 dark:text-white lg:text-5xl">
                        Kelola kegiatan akademik sekolah dalam satu aplikasi.
                    </h1>
                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-gray-600 dark:text-gray-400 lg:text-lg">
                        {{ config('app.name', 'Aplikasi Akademik Sekolah') }} membantu sekolah mengelola data master,
                        kelas, jadwal, kehadiran, tugas, nilai, hingga rekap dan cetak laporan dengan alur yang rapi.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 rounded-lg bg-amber-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500/50">
                            Login Admin / Guru
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
                            </svg>
                        </a>
                        <a href="#fitur" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 shadow-sm transition hover:bg-gray-50 dark:border-white/10 dark:bg-gray-900 dark:text-white dark:hover:bg-gray-800">
                            Lihat Fitur
                        </a>
                    </div>
                    <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                        <strong class="font-semibold text-gray-900 dark:text-white">Akses internal.</strong> Gunakan akun admin atau guru untuk masuk ke panel pengelolaan.
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900" aria-label="Ringkasan modul aplikasi">
                    <div class="mb-4 flex items-center justify-between gap-3 border-b border-gray-200 pb-4 dark:border-white/10">
                        <div class="text-sm font-semibold">
                            Ringkasan Akademik
                            <span class="block text-xs font-normal text-gray-500 dark:text-gray-400">Data tersusun per tahun ajaran dan semester</span>
                        </div>
                        <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">Siap digunakan</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-900">
                            <div class="text-xs text-gray-500 dark:text-gray-400">Modul utama</div>
                            <div class="mt-1 text-lg font-semibold">Kelas &amp; Nilai</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Penugasan, jadwal, tugas, rekap</div>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-900">
                            <div class="text-xs text-gray-500 dark:text-gray-400">Akses pengguna</div>
                            <div class="mt-1 text-lg font-semibold">Admin &amp; Guru</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Hak akses sesuai peran</div>
                        </div>
                    </div>

                    <div class="mt-3 grid gap-2.5">
                        <div class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 dark:border-white/10">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">1</div>
                            <div>
                                <div class="text-xs font-semibold">Data master rapi</div>
                                <div class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Tahun ajaran, semester, jurusan, tingkat, mapel, guru, dan siswa.</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 dark:border-white/10">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">2</div>
                            <div>
                                <div class="text-xs font-semibold">Operasional harian</div>
                                <div class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Penempatan siswa, jadwal, sesi absensi, dan input kehadiran rombel.</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 dark:border-white/10">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">3</div>
                            <div>
                                <div class="text-xs font-semibold">Penilaian &amp; laporan</div>
                                <div class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Komponen nilai, input nilai massal, rekap, cetak, dan export CSV.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="pb-8 pt-4">
                <h2 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white lg:text-3xl">Fitur yang mendukung kerja sekolah</h2>
                <p class="mt-2 max-w-2xl text-sm text-gray-600 dark:text-gray-400">Dirancang untuk kebutuhan operasional akademik harian, dari pengaturan data dasar sampai laporan nilai dan kehadiran.</p>

                <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-300 dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-500/40">
                        <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">M</div>
                        <h3 class="text-sm font-semibold">Master Data Akademik</h3>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">Kelola profil sekolah, tahun ajaran, semester, tingkat kelas, jurusan, mata pelajaran, guru, dan siswa.</p>
                    </article>
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-300 dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-500/40">
                        <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">K</div>
                        <h3 class="text-sm font-semibold">Kelas &amp; Jadwal</h3>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">Atur rombel per tahun ajaran, penempatan siswa, penugasan mengajar, wali kelas, dan jadwal pelajaran.</p>
                    </article>
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-300 dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-500/40">
                        <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">A</div>
                        <h3 class="text-sm font-semibold">Kehadiran Siswa</h3>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">Catat sesi absensi dan kehadiran per rombel, lalu lihat riwayat serta rekap kehadiran siswa per semester.</p>
                    </article>
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-300 dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-500/40">
                        <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">N</div>
                        <h3 class="text-sm font-semibold">Penilaian Terstruktur</h3>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">Gunakan komponen penilaian berbobot, tugas, dan input nilai rombel massal untuk proses penilaian yang lebih cepat.</p>
                    </article>
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-300 dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-500/40">
                        <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">R</div>
                        <h3 class="text-sm font-semibold">Rekap &amp; Cetak</h3>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">Hasilkan rekap nilai, riwayat nilai tugas, dan laporan kehadiran yang siap dicetak atau diexport ke CSV.</p>
                    </article>
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-300 dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-500/40">
                        <div class="mb-3 grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-sm font-semibold text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">P</div>
                        <h3 class="text-sm font-semibold">Akses Berdasarkan Peran</h3>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">Admin mengelola data secara penuh, sementara guru fokus pada data yang terkait penugasan mengajarnya.</p>
                    </article>
                </div>
            </section>

            <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white px-6 py-4 shadow-sm dark:border-white/10 dark:bg-gray-900" aria-label="Peran pengguna">
                <p class="text-sm text-gray-600 dark:text-gray-400"><strong class="font-semibold text-gray-950 dark:text-white">Untuk siapa?</strong> Panel ini digunakan oleh tim sekolah sesuai hak akses masing-masing.</p>
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 dark:border-white/10 dark:bg-gray-800 dark:text-gray-300">Admin</span>
                    <span class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 dark:border-white/10 dark:bg-gray-800 dark:text-gray-300">Guru</span>
                    <span class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 dark:border-white/10 dark:bg-gray-800 dark:text-gray-300">Staf</span>
                    <span class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-medium text-gray-700 dark:border-white/10 dark:bg-gray-800 dark:text-gray-300">Kepala Sekolah</span>
                </div>
            </section>

            <section class="my-6 flex flex-wrap items-center justify-between gap-5 rounded-xl border border-amber-600 bg-amber-600 p-7 text-white shadow-sm">
                <div>
                    <h2 class="text-xl font-bold tracking-tight lg:text-2xl">Mulai kelola data akademik</h2>
                    <p class="mt-1.5 max-w-xl text-sm text-white/85">Masuk ke panel untuk mengelola data sekolah, memantau kehadiran, dan memproses nilai siswa.</p>
                </div>
                <a href="{{ url('/admin') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-amber-800 shadow-sm transition hover:bg-amber-50 focus:outline-none focus:ring-2 focus:ring-white/60">
                    Masuk ke Panel Admin / Guru
                </a>
            </section>
        </main>

        <footer class="mx-auto flex w-full max-w-6xl flex-wrap justify-between gap-3 px-6 pb-8 text-xs text-gray-500 dark:text-gray-400">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Aplikasi Akademik Sekolah') }}.</span>
            <span>Dibangun dengan Laravel &amp; Filament.</span>
        </footer>
    </body>
</html>
