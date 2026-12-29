@php
    $authUser = auth()->user();
    $dashboardRoute = $authUser && $authUser->isMentor() ? route('mentor.dashboard') : route('dashboard');
    $canOpenDashboard = $authUser && ($authUser->isAdminHse() || $authUser->isMentor());
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSE Mentoring System - Pertamina Drilling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        chalk: { DEFAULT: '#FFFFFF', soft: '#E6EBF1' },
                        slatebrand: { light: '#A2B5CB', DEFAULT: '#6C829D' },
                        midnight: { DEFAULT: '#000B58', soft: '#1A2258' },
                        royal: { DEFAULT: '#00139E', soft: '#1D2FB5' },
                        flare: { DEFAULT: '#FF1414', soft: '#FF6262' }
                    }
                }
            }
        }
    </script>
    <style>
        .hero-bg {
            background: radial-gradient(circle at top right, rgba(255, 20, 20, 0.24), transparent 38%),
                        radial-gradient(circle at bottom left, rgba(29, 47, 181, 0.50), transparent 44%),
                        linear-gradient(135deg, #000B58 0%, #1A2258 50%, #00139E 100%);
        }
        .stat-glass {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
    </style>
    @include('partials.glass-bg')
</head>
<body class="glass-canvas text-midnight font-sans antialiased selection:bg-flare selection:text-white">

    <!-- Floating Glass Navbar -->
    <div class="sticky top-3 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto glass-header rounded-2xl px-5 sm:px-7 h-16 sm:h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-white rounded-xl px-2 py-1 shadow-sm border border-chalk-soft/60">
                    <img src="{{ asset('images/logo pertamina.png') }}" alt="Pertamina Drilling" class="h-8 sm:h-9 w-auto object-contain">
                </div>
                <div class="hidden sm:block leading-tight">
                    <span class="block text-sm font-extrabold tracking-wide text-midnight">SSE MONITORING</span>
                    <span class="block text-[11px] font-medium text-slatebrand">Pertamina Drilling • TKO F002</span>
                </div>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <a href="#alur" class="hidden md:inline-block text-sm font-semibold text-slatebrand hover:text-royal transition">
                    Alur Program
                </a>
                <a href="#aspek" class="hidden md:inline-block text-sm font-semibold text-slatebrand hover:text-royal transition">
                    Komponen F002
                </a>
                @if($canOpenDashboard)
                    <a href="{{ $dashboardRoute }}" class="inline-flex items-center gap-2 bg-royal hover:bg-midnight text-white text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-xl shadow-sm transition">
                        Ke Dashboard
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2.5 rounded-xl border border-chalk-soft bg-white/80 hover:bg-flare hover:text-white hover:border-flare text-xs sm:text-sm font-bold text-midnight transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-royal hover:bg-midnight text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition">
                        Login
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                @endif
            </div>
        </nav>
    </div>

    <!-- Floating Rounded Hero Card -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-10">
        <div class="hero-bg relative overflow-hidden text-white rounded-[32px] p-8 sm:p-12 lg:p-14 shadow-2xl border border-white/15">
            <div class="grid lg:grid-cols-12 gap-10 items-center relative z-10">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 bg-white/12 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase">
                        <span class="w-2 h-2 rounded-full bg-flare"></span>
                        Short Service Employee • TKO F002
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.15] tracking-tight">
                        Mentoring &amp; Evaluasi <br>
                        <span class="text-slatebrand-light">Rig Crew SSE</span> Lebih Rapi
                    </h1>

                    <p class="text-sm sm:text-base lg:text-lg text-chalk-soft/90 max-w-xl leading-relaxed">
                        Pantau progres pelatihan wajib, penilaian kompetensi, persetujuan berjenjang, hingga cetak dokumen resmi TKO No. B08-012/PHR85530/2022-S9-F002 Rev.1 dalam satu platform.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="{{ $canOpenDashboard ? $dashboardRoute : route('login') }}" class="inline-flex items-center gap-2 bg-flare hover:bg-flare-soft text-white font-bold px-6 py-3.5 rounded-2xl shadow-lg shadow-flare/25 transition">
                            {{ $canOpenDashboard ? 'Buka Dashboard' : 'Masuk ke Sistem' }}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                        </a>
                        <a href="#alur" class="inline-flex items-center gap-2 bg-white/12 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white font-semibold px-6 py-3.5 rounded-2xl transition">
                            Lihat Tahapan
                        </a>
                    </div>
                </div>

                <!-- Highlight Card -->
                <div class="lg:col-span-5">
                    <div class="stat-glass rounded-3xl p-7 sm:p-8 space-y-6 shadow-2xl">
                        <div class="flex items-center justify-between border-b border-white/15 pb-4">
                            <span class="text-sm font-semibold text-chalk-soft">Ringkasan Program SSE</span>
                            <span class="text-xs font-bold bg-flare px-3 py-1 rounded-full">Rig Crew</span>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                                <p class="text-3xl font-extrabold text-white">6</p>
                                <p class="text-xs text-chalk-soft mt-1 leading-snug">Jabatan Matriks<br>Mentoring</p>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                                <p class="text-3xl font-extrabold text-white">3</p>
                                <p class="text-xs text-chalk-soft mt-1 leading-snug">Aspek Utama<br>Penilaian</p>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                                <p class="text-3xl font-extrabold text-white">3 Bln</p>
                                <p class="text-xs text-chalk-soft mt-1 leading-snug">Minimal Evaluasi<br>Early Release</p>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                                <p class="text-3xl font-extrabold text-white">6 Bln</p>
                                <p class="text-xs text-chalk-soft mt-1 leading-snug">Masa Program<br>Release Normal</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Program Section -->
    <section id="alur" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-widest text-flare bg-flare/10 px-3.5 py-1.5 rounded-full">Alur Kerja</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-midnight mt-2.5">Tahapan Mentoring SSE</h2>
                </div>
                <p class="text-sm text-slatebrand max-w-md">
                    Pemisahan peran yang jelas antara Admin HSE sebagai pengelola/verifikator dan Mentor sebagai penilai lapangan.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="glass-panel hover-card rounded-[26px] p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-2xl bg-royal/12 text-royal font-extrabold flex items-center justify-center mb-4">01</div>
                        <h3 class="text-base font-extrabold text-midnight">Registrasi Mentee</h3>
                        <p class="text-sm text-slatebrand mt-2 leading-relaxed">
                            Admin HSE mendaftarkan pekerja baru, jabatan rig crew, nomor kru, dan menunjuk Mentor.
                        </p>
                    </div>
                    <span class="mt-4 inline-block text-[11px] font-bold text-royal">Admin HSE</span>
                </div>

                <div class="glass-panel hover-card rounded-[26px] p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-2xl bg-midnight/10 text-midnight font-extrabold flex items-center justify-center mb-4">02</div>
                        <h3 class="text-base font-extrabold text-midnight">Simpan Progres Draft</h3>
                        <p class="text-sm text-slatebrand mt-2 leading-relaxed">
                            Mentor mencentang pelatihan wajib bertahap (0–7) dan mengisi nilai kompetensi sementara.
                        </p>
                    </div>
                    <span class="mt-4 inline-block text-[11px] font-bold text-midnight">Mentor Lapangan</span>
                </div>

                <div class="glass-panel hover-card rounded-[26px] p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 font-extrabold flex items-center justify-center mb-4">03</div>
                        <h3 class="text-base font-extrabold text-midnight">Kirim Evaluasi Final</h3>
                        <p class="text-sm text-slatebrand mt-2 leading-relaxed">
                            Setelah 7 pelatihan dan 4 skor lengkap, Mentor mengirim rekomendasi status ke Admin HSE.
                        </p>
                    </div>
                    <span class="mt-4 inline-block text-[11px] font-bold text-amber-700">Mentor → Admin</span>
                </div>

                <div class="glass-panel hover-card rounded-[26px] p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-2xl bg-flare/12 text-flare font-extrabold flex items-center justify-center mb-4">04</div>
                        <h3 class="text-base font-extrabold text-midnight">Verifikasi &amp; Cetak PDF</h3>
                        <p class="text-sm text-slatebrand mt-2 leading-relaxed">
                            Admin HSE mengisi approver Rig Supt/WSR/PHR, mengesahkan status, lalu mencetak template TTD.
                        </p>
                    </div>
                    <span class="mt-4 inline-block text-[11px] font-bold text-flare">Admin HSE</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Aspek Penilaian Section -->
    <section id="aspek" class="py-12 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="glass-panel rounded-[32px] p-7 sm:p-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-widest text-royal bg-royal/10 px-3.5 py-1.5 rounded-full">Standar TKO F002</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-midnight mt-2.5">Komponen Evaluasi Utama</h2>
                    </div>
                    <a href="{{ $canOpenDashboard ? $dashboardRoute : route('login') }}" class="inline-flex items-center gap-2 text-sm font-bold text-royal hover:text-flare transition">
                        Mulai Evaluasi Sekarang →
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div class="glass-soft hover-card rounded-2xl p-6 border-l-4 border-l-royal">
                        <span class="text-xs font-bold text-royal uppercase tracking-wider">Bagian 1</span>
                        <h3 class="text-lg font-extrabold text-midnight mt-1">Pelatihan Mandatory</h3>
                        <p class="text-sm text-slatebrand mt-2.5 leading-relaxed">
                            Induksi HES, Basic First Aid &amp; CPR, Fire Fighting, Working at Height, Confined Space, LOTO, dan Stop Work Authority.
                        </p>
                    </div>

                    <div class="glass-soft hover-card rounded-2xl p-6 border-l-4 border-l-midnight">
                        <span class="text-xs font-bold text-midnight uppercase tracking-wider">Bagian 2</span>
                        <h3 class="text-lg font-extrabold text-midnight mt-1">Kompetensi Umum</h3>
                        <p class="text-sm text-slatebrand mt-2.5 leading-relaxed">
                            Skor 0–100 untuk Komunikasi, Kesadaran K3, Teknis Kerja, dan Kedisiplinan dengan kalkulasi rata-rata otomatis.
                        </p>
                    </div>

                    <div class="glass-soft hover-card rounded-2xl p-6 border-l-4 border-l-flare">
                        <span class="text-xs font-bold text-flare uppercase tracking-wider">Bagian 3 &amp; 4</span>
                        <h3 class="text-lg font-extrabold text-midnight mt-1">Sertifikat &amp; Approval</h3>
                        <p class="text-sm text-slatebrand mt-2.5 leading-relaxed">
                            Sertifikat khusus + tanggal kedaluwarsa, catatan evaluator, serta tanda tangan Acknowledge Rig Supt, WSR, dan PHR.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="max-w-7xl mx-auto px-4 sm:px-6 pb-8">
        <div class="glass-sidebar text-chalk-soft rounded-[24px] px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-white rounded-xl px-2.5 py-1">
                    <img src="{{ asset('images/logo pertamina.png') }}" alt="Pertamina Drilling" class="h-6 w-auto object-contain">
                </div>
                <span class="text-sm font-medium">© 2026 Sistem Mentoring SSE — Pertamina Drilling</span>
            </div>
            <p class="text-xs text-slatebrand-light">Kerja Praktik • Universitas Sriwijaya</p>
        </div>
    </footer>

    @if($canOpenDashboard)
        @include('partials.logout-modal')
    @endif

</body>
</html>
