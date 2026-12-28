<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Aplikasi Akademik Sekolah') }}</title>
        <meta name="description" content="Aplikasi manajemen akademik sekolah untuk admin dan guru: data master, kelas, jadwal, kehadiran, penilaian, dan laporan.">
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <style>
            :root {
                --bg: #f6f8f7;
                --ink: #17211d;
                --muted: #5f6f68;
                --line: #dbe5e0;
                --brand: #1f7a5a;
                --brand-dark: #165c44;
                --brand-soft: #e7f3ee;
                --paper: #ffffff;
                --gold: #d7a74a;
            }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: var(--ink);
                background:
                    radial-gradient(900px 420px at 10% -10%, #dcefe7 0%, transparent 70%),
                    radial-gradient(700px 360px at 100% 0%, #f3ead6 0%, transparent 70%),
                    var(--bg);
                line-height: 1.5;
            }
            a { color: inherit; text-decoration: none; }
            .container { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
            .nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 24px 0;
            }
            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                letter-spacing: -0.01em;
            }
            .brand-mark {
                width: 42px;
                height: 42px;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--brand) 0%, #3aa67f 100%);
                color: #fff;
                display: grid;
                place-items: center;
                box-shadow: 0 10px 24px rgba(31, 122, 90, 0.22);
                font-size: 18px;
            }
            .brand small {
                display: block;
                color: var(--muted);
                font-weight: 500;
                font-size: 12px;
                margin-top: 2px;
            }
            .nav-actions { display: flex; align-items: center; gap: 12px; }
            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 12px 20px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 14px;
                border: 1px solid transparent;
                transition: all 180ms ease;
                cursor: pointer;
                white-space: nowrap;
            }
            .btn-primary {
                background: var(--brand);
                color: #fff;
                box-shadow: 0 10px 24px rgba(31, 122, 90, 0.2);
            }
            .btn-primary:hover { background: var(--brand-dark); transform: translateY(-1px); }
            .btn-secondary {
                background: rgba(255,255,255,0.7);
                border-color: var(--line);
                color: var(--ink);
            }
            .btn-secondary:hover { background: #fff; border-color: #bfd0c8; }
            .hero {
                display: grid;
                grid-template-columns: 1.1fr 0.9fr;
                gap: 32px;
                align-items: center;
                padding: 28px 0 24px;
            }
            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 8px 14px;
                background: rgba(255,255,255,0.75);
                border: 1px solid var(--line);
                color: var(--brand-dark);
                border-radius: 999px;
                font-size: 13px;
                font-weight: 600;
                margin-bottom: 18px;
            }
            .eyebrow-dot {
                width: 8px; height: 8px; border-radius: 50%; background: var(--gold);
                box-shadow: 0 0 0 4px rgba(215, 167, 74, 0.16);
            }
            h1 {
                margin: 0;
                font-size: clamp(34px, 5vw, 56px);
                line-height: 1.08;
                letter-spacing: -0.03em;
                max-width: 760px;
            }
            .hero p.lead {
                margin: 20px 0 0;
                font-size: 18px;
                color: var(--muted);
                max-width: 680px;
            }
            .hero-cta {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                margin-top: 30px;
                align-items: center;
            }
            .hero-note {
                margin-top: 18px;
                color: var(--muted);
                font-size: 13px;
            }
            .hero-note strong { color: var(--ink); }
            .panel {
                background: rgba(255,255,255,0.82);
                backdrop-filter: blur(8px);
                border: 1px solid rgba(219, 229, 224, 0.9);
                border-radius: 24px;
                box-shadow: 0 20px 50px rgba(23, 33, 29, 0.08);
            }
            .preview { padding: 22px; }
            .preview-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding-bottom: 16px;
                border-bottom: 1px solid var(--line);
                margin-bottom: 16px;
            }
            .preview-title { font-weight: 700; font-size: 15px; }
            .preview-title span { display: block; color: var(--muted); font-size: 12px; font-weight: 500; margin-top: 3px; }
            .status-pill {
                padding: 7px 12px;
                border-radius: 999px;
                background: #ecf8f2;
                color: #1d7a57;
                font-size: 12px;
                font-weight: 700;
            }
            .stats {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .stat {
                padding: 16px;
                border-radius: 16px;
                background: #fbfdfc;
                border: 1px solid #e7eeeb;
            }
            .stat-label { font-size: 12px; color: var(--muted); margin-bottom: 6px; }
            .stat-value { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; }
            .stat-meta { margin-top: 6px; font-size: 12px; color: #6b8a7c; }
            .list {
                margin-top: 14px;
                display: grid;
                gap: 10px;
            }
            .list-item {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                padding: 12px 14px;
                border-radius: 14px;
                background: #f8fbfa;
                border: 1px solid #e8efec;
            }
            .list-icon {
                width: 28px; height: 28px; border-radius: 9px;
                background: var(--brand-soft); color: var(--brand);
                display: grid; place-items: center; flex: 0 0 auto;
                font-size: 13px; font-weight: 700;
            }
            .list-item strong { display: block; font-size: 13px; margin-bottom: 2px; }
            .list-item span { display: block; font-size: 12px; color: var(--muted); }
            .section { padding: 28px 0 10px; }
            .section-head {
                display: flex;
                justify-content: space-between;
                align-items: flex-end;
                gap: 20px;
                margin-bottom: 18px;
            }
            .section-head h2 {
                margin: 0;
                font-size: 28px;
                letter-spacing: -0.02em;
            }
            .section-head p {
                margin: 8px 0 0;
                color: var(--muted);
                max-width: 700px;
            }
            .grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }
            .card {
                background: rgba(255,255,255,0.78);
                border: 1px solid var(--line);
                border-radius: 20px;
                padding: 22px;
            }
            .card-icon {
                width: 44px; height: 44px; border-radius: 14px;
                display: grid; place-items: center;
                background: var(--brand-soft); color: var(--brand);
                font-size: 18px; margin-bottom: 14px;
            }
            .card h3 { margin: 0 0 8px; font-size: 17px; letter-spacing: -0.01em; }
            .card p { margin: 0; color: var(--muted); font-size: 14px; }
            .role-strip {
                margin-top: 18px;
                padding: 20px 22px;
                display: flex;
                flex-wrap: wrap;
                gap: 14px 24px;
                align-items: center;
                justify-content: space-between;
            }
            .role-strip p { margin: 0; color: var(--muted); font-size: 14px; }
            .role-strip strong { color: var(--ink); }
            .roles { display: flex; flex-wrap: wrap; gap: 10px; }
            .role {
                padding: 8px 12px;
                border-radius: 999px;
                background: #f7faf9;
                border: 1px solid var(--line);
                font-size: 12px;
                font-weight: 600;
                color: #41524c;
            }
            .cta {
                margin: 28px 0 40px;
                padding: 28px;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                background: linear-gradient(135deg, #1f7a5a 0%, #2c8f6d 100%);
                color: #fff;
                border: none;
            }
            .cta h2 { margin: 0; font-size: 28px; letter-spacing: -0.02em; }
            .cta p { margin: 8px 0 0; color: rgba(255,255,255,0.84); max-width: 640px; }
            .cta .btn-primary {
                background: #fff;
                color: #1a654c;
                box-shadow: none;
            }
            .cta .btn-primary:hover { background: #f3faf7; }
            footer {
                padding: 10px 0 36px;
                color: var(--muted);
                font-size: 13px;
                display: flex;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
            }
            @media (max-width: 960px) {
                .hero { grid-template-columns: 1fr; padding-top: 10px; }
                .grid { grid-template-columns: 1fr; }
            }
            @media (max-width: 640px) {
                .container { width: min(1120px, calc(100% - 32px)); }
                .nav { flex-direction: column; align-items: flex-start; }
                .nav-actions { width: 100%; }
                .nav-actions .btn { width: 100%; }
                .hero-cta { flex-direction: column; align-items: stretch; }
                .hero-cta .btn { width: 100%; }
                .stats { grid-template-columns: 1fr; }
                .section-head { flex-direction: column; align-items: flex-start; }
                .cta { padding: 22px; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <header class="nav">
                <div class="brand">
                    <div class="brand-mark" aria-hidden="true">A</div>
                    <div>
                        {{ config('app.name', 'Aplikasi Akademik Sekolah') }}
                        <small>Manajemen akademik satu sekolah</small>
                    </div>
                </div>
                <div class="nav-actions">
                    <a class="btn btn-primary" href="{{ url('/admin') }}">Masuk ke Panel</a>
                </div>
            </header>

            <main>
                <section class="hero">
                    <div>
                        <div class="eyebrow">
                            <span class="eyebrow-dot" aria-hidden="true"></span>
                            Sistem akademik untuk admin & guru
                        </div>
                        <h1>Kelola kegiatan akademik sekolah dalam satu aplikasi.</h1>
                        <p class="lead">
                            {{ config('app.name', 'Aplikasi Akademik Sekolah') }} membantu sekolah mengelola data master,
                            kelas, jadwal, kehadiran, tugas, nilai, hingga rekap dan cetak laporan dengan alur yang rapi.
                        </p>
                        <div class="hero-cta">
                            <a class="btn btn-primary" href="{{ url('/admin') }}">Login Admin / Guru</a>
                            <a class="btn btn-secondary" href="#fitur">Lihat Fitur</a>
                        </div>
                        <p class="hero-note">
                            <strong>Akses internal.</strong> Gunakan akun admin atau guru untuk masuk ke panel pengelolaan.
                        </p>
                    </div>

                    <div class="panel preview" aria-label="Ringkasan modul aplikasi">
                        <div class="preview-top">
                            <div class="preview-title">
                                Ringkasan Akademik
                                <span>Data tersusun per tahun ajaran dan semester</span>
                            </div>
                            <div class="status-pill">Siap digunakan</div>
                        </div>

                        <div class="stats">
                            <div class="stat">
                                <div class="stat-label">Modul utama</div>
                                <div class="stat-value">Kelas & Nilai</div>
                                <div class="stat-meta">Penugasan, jadwal, tugas, rekap</div>
                            </div>
                            <div class="stat">
                                <div class="stat-label">Akses pengguna</div>
                                <div class="stat-value">Admin & Guru</div>
                                <div class="stat-meta">Hak akses sesuai peran</div>
                            </div>
                        </div>

                        <div class="list">
                            <div class="list-item">
                                <div class="list-icon">1</div>
                                <div>
                                    <strong>Data master rapi</strong>
                                    <span>Tahun ajaran, semester, jurusan, tingkat, mapel, guru, dan siswa.</span>
                                </div>
                            </div>
                            <div class="list-item">
                                <div class="list-icon">2</div>
                                <div>
                                    <strong>Operasional harian</strong>
                                    <span>Penempatan siswa, jadwal, sesi absensi, dan input kehadiran rombel.</span>
                                </div>
                            </div>
                            <div class="list-item">
                                <div class="list-icon">3</div>
                                <div>
                                    <strong>Penilaian & laporan</strong>
                                    <span>Komponen nilai, input nilai massal, rekap, cetak, dan export CSV.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section" id="fitur">
                    <div class="section-head">
                        <div>
                            <h2>Fitur yang mendukung kerja sekolah</h2>
                            <p>Dirancang untuk kebutuhan operasional akademik harian, dari pengaturan data dasar sampai laporan nilai dan kehadiran.</p>
                        </div>
                    </div>

                    <div class="grid">
                        <article class="card">
                            <div class="card-icon" aria-hidden="true">M</div>
                            <h3>Master Data Akademik</h3>
                            <p>Kelola profil sekolah, tahun ajaran, semester, tingkat kelas, jurusan, mata pelajaran, guru, dan siswa.</p>
                        </article>
                        <article class="card">
                            <div class="card-icon" aria-hidden="true">K</div>
                            <h3>Kelas & Jadwal</h3>
                            <p>Atur rombel per tahun ajaran, penempatan siswa, penugasan mengajar, wali kelas, dan jadwal pelajaran.</p>
                        </article>
                        <article class="card">
                            <div class="card-icon" aria-hidden="true">A</div>
                            <h3>Kehadiran Siswa</h3>
                            <p>Catat sesi absensi dan kehadiran per rombel, lalu lihat riwayat serta rekap kehadiran siswa per semester.</p>
                        </article>
                        <article class="card">
                            <div class="card-icon" aria-hidden="true">N</div>
                            <h3>Penilaian Terstruktur</h3>
                            <p>Gunakan komponen penilaian berbobot, tugas, dan input nilai rombel massal untuk proses penilaian yang lebih cepat.</p>
                        </article>
                        <article class="card">
                            <div class="card-icon" aria-hidden="true">R</div>
                            <h3>Rekap & Cetak</h3>
                            <p>Hasilkan rekap nilai, riwayat nilai tugas, dan laporan kehadiran yang siap dicetak atau diexport ke CSV.</p>
                        </article>
                        <article class="card">
                            <div class="card-icon" aria-hidden="true">P</div>
                            <h3>Akses Berdasarkan Peran</h3>
                            <p>Admin mengelola data secara penuh, sementara guru fokus pada data yang terkait penugasan mengajarnya.</p>
                        </article>
                    </div>
                </section>

                <section class="panel role-strip" aria-label="Peran pengguna">
                    <p><strong>Untuk siapa?</strong> Panel ini digunakan oleh tim sekolah sesuai hak akses masing-masing.</p>
                    <div class="roles">
                        <span class="role">Admin</span>
                        <span class="role">Guru</span>
                        <span class="role">Staf</span>
                        <span class="role">Kepala Sekolah</span>
                    </div>
                </section>

                <section class="panel cta">
                    <div>
                        <h2>Mulai kelola data akademik</h2>
                        <p>Masuk ke panel untuk mengelola data sekolah, memantau kehadiran, dan memproses nilai siswa.</p>
                    </div>
                    <a class="btn btn-primary" href="{{ url('/admin') }}">Masuk ke Panel Admin / Guru</a>
                </section>
            </main>

            <footer>
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'Aplikasi Akademik Sekolah') }}.</span>
                <span>Dibangun dengan Laravel &amp; Filament.</span>
            </footer>
        </div>
    </body>
</html>
