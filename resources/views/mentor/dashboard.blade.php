<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mentor - SSE Mentoring System</title>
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
    @include('partials.glass-bg')
</head>
<body class="glass-canvas text-midnight antialiased min-h-screen flex">

    @include('partials.sidebar')

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Floating Glass Topbar -->
        <header class="h-18 sm:h-20 glass-header mx-4 lg:mx-6 mt-3 rounded-2xl px-5 lg:px-7 flex items-center justify-between sticky top-3 z-40">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="openMobileSidebar()" class="lg:hidden p-2 rounded-xl border border-chalk-soft bg-white/80 text-midnight hover:bg-white transition" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-extrabold text-midnight truncate">Dashboard Mentor</h1>
                    <p class="text-xs text-slatebrand truncate">Pekerja baru (SSE) bimbingan Anda • TKO F002</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('evaluasi.sse') }}" class="inline-flex items-center gap-2 bg-royal hover:bg-midnight text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                    Buka Form F002
                </a>
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-xl border border-chalk-soft bg-white/80 text-xs font-bold text-midnight hover:bg-white transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 sm:p-6 space-y-6 max-w-7xl w-full mx-auto">

            <!-- Bento Header -->
            <section class="grid lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-5 relative overflow-hidden bg-gradient-to-br from-midnight via-midnight-soft to-royal text-white rounded-[28px] p-6 sm:p-7 shadow-xl border border-white/15 flex flex-col justify-between">
                    <div class="absolute -bottom-10 -right-10 w-44 h-44 bg-flare/25 rounded-full pointer-events-none blur-2xl"></div>
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-2 bg-white/12 backdrop-blur-md border border-white/15 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider mb-3">
                            <span class="w-2 h-2 rounded-full bg-flare"></span>
                            {{ $user->jabatan ?? 'Mentor Lapangan' }}
                        </span>
                        <h2 class="text-2xl font-extrabold leading-snug">Halo, {{ $user->name }}</h2>
                        <p class="text-xs sm:text-sm text-chalk-soft/85 mt-2 leading-relaxed">
                            Simpan progres checklist pelatihan bertahap sebagai draft, lalu kirim ke Admin HSE setelah seluruh kompetensi terpenuhi.
                        </p>
                    </div>
                    <div class="relative z-10 mt-6 flex flex-wrap gap-2.5">
                        <a href="{{ route('evaluasi.sse') }}" class="inline-flex items-center gap-1.5 bg-white text-midnight hover:bg-chalk-soft text-xs font-extrabold px-4 py-2 rounded-xl shadow-sm transition">
                            Isi Form Evaluasi →
                        </a>
                    </div>
                </div>

                <!-- 2x2 Interactive Bento Cards -->
                <div class="lg:col-span-7 grid grid-cols-2 gap-4">
                    <button type="button" onclick="quickFilterMentorStage('')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-slatebrand uppercase tracking-wider">Mentee Bimbingan</p>
                            <p class="text-3xl font-extrabold text-midnight mt-1">{{ $totalMentee }}</p>
                        </div>
                        <span class="w-11 h-11 rounded-2xl bg-royal/12 text-royal flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                    </button>

                    <button type="button" onclick="quickFilterMentorStage('belum_dimulai')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-slatebrand uppercase tracking-wider">Belum Dievaluasi</p>
                            <p class="text-3xl font-extrabold text-midnight mt-1">{{ $belumEvaluasi }}</p>
                        </div>
                        <span class="w-11 h-11 rounded-2xl bg-flare/12 text-flare flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </span>
                    </button>

                    <button type="button" onclick="quickFilterMentorStage('draft')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-slatebrand uppercase tracking-wider">Sedang Aktif</p>
                            <p class="text-3xl font-extrabold text-midnight mt-1">{{ $totalAktif }}</p>
                        </div>
                        <span class="w-11 h-11 rounded-2xl bg-midnight/10 text-midnight flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </span>
                    </button>

                    <button type="button" onclick="quickFilterMentorStage('terverifikasi')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-slatebrand uppercase tracking-wider">Lulus / Release</p>
                            <p class="text-3xl font-extrabold text-midnight mt-1">{{ $totalRelease }}</p>
                        </div>
                        <span class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </button>
                </div>
            </section>

            <!-- Tabel Mentee Bimbingan -->
            <section id="tabel-mentor-mentee" class="glass-panel rounded-[28px] overflow-hidden">
                <div class="px-6 py-5 border-b border-chalk-soft/80 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-extrabold text-midnight">Daftar Mentee Bimbingan</h3>
                            <p class="text-xs text-slatebrand mt-0.5">Hanya menampilkan pekerja baru yang ditugaskan kepada Anda</p>
                        </div>
                        <input id="mentorDashSearchInput" type="search" placeholder="Cari nama, jabatan, no. kru..."
                            class="bg-white/85 border border-chalk-soft rounded-xl px-3.5 py-2 text-xs text-midnight placeholder:text-slatebrand focus:outline-none focus:border-royal w-full sm:w-64">
                    </div>

                    <div class="flex flex-wrap items-center gap-2" id="mentorStagePills">
                        <button type="button" data-stage="" class="mentor-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-midnight text-white transition">Semua</button>
                        <button type="button" data-stage="belum_dimulai" class="mentor-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-slatebrand border border-chalk-soft hover:bg-white transition">Belum Dimulai</button>
                        <button type="button" data-stage="draft" class="mentor-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-royal border border-royal/20 hover:bg-royal/5 transition">Draft</button>
                        <button type="button" data-stage="menunggu_admin" class="mentor-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-amber-700 border border-amber-200 hover:bg-amber-50 transition">Menunggu Admin</button>
                        <button type="button" data-stage="terverifikasi" class="mentor-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-emerald-700 border border-emerald-200 hover:bg-emerald-50 transition">Terverifikasi</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white/60 text-midnight text-xs uppercase tracking-wider border-b border-chalk-soft/70">
                            <tr>
                                <th class="py-3.5 px-6">Nama SSE</th>
                                <th class="py-3.5 px-4">Jabatan</th>
                                <th class="py-3.5 px-4">No. Kru</th>
                                <th class="py-3.5 px-4 text-center">Progres</th>
                                <th class="py-3.5 px-4 text-center">Skor F002</th>
                                <th class="py-3.5 px-4 text-center">Rekomendasi</th>
                                <th class="py-3.5 px-4 text-center">Status Final</th>
                                <th class="py-3.5 px-4 text-center">Status Evaluasi</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-chalk-soft/70">
                            @forelse($mentees as $item)
                                @php
                                    $pelatihanArr = is_string($item->pelatihan_mandatory) ? json_decode($item->pelatihan_mandatory, true) : ($item->pelatihan_mandatory ?? []);
                                    $pelatihanCount = is_array($pelatihanArr) ? count($pelatihanArr) : 0;
                                    $progressPct = $item->evaluator_id ? (int) round(($pelatihanCount / 7) * 100) : 0;
                                    $mentorStage = $item->verified_at
                                        ? 'terverifikasi'
                                        : ($item->submitted_at
                                            ? 'menunggu_admin'
                                            : ($item->evaluator_id ? 'draft' : 'belum_dimulai'));
                                @endphp
                                <tr class="mentor-mentee-row hover:bg-white/65 transition"
                                    data-search="{{ strtolower(($item->mentee_name ?? '') . ' ' . ($item->jabatan_sse ?? '') . ' ' . ($item->no_kru ?? '')) }}"
                                    data-stage="{{ $mentorStage }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <span class="w-9 h-9 rounded-2xl bg-royal/10 text-royal font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($item->mentee_name ?? 'M', 0, 1)) }}
                                            </span>
                                            <span class="font-bold text-midnight">{{ $item->mentee_name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $item->jabatan_sse ?? '-' }}</td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $item->no_kru ?? '-' }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="inline-flex flex-col items-center gap-1">
                                            <span class="text-xs font-semibold text-midnight">{{ $item->evaluator_id ? $pelatihanCount . '/7 Pelatihan' : '0/7 Pelatihan' }}</span>
                                            <div class="w-20 h-1.5 rounded-full bg-chalk-soft overflow-hidden">
                                                <div class="h-full rounded-full {{ $progressPct === 100 ? 'bg-emerald-500' : 'bg-royal' }}" style="width: {{ $progressPct }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-midnight">
                                        {{ $item->skor_total !== null ? $item->skor_total : '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-center text-xs font-semibold text-slatebrand">
                                        {{ $item->rekomendasi_status ? strtoupper(str_replace('_', ' ', $item->rekomendasi_status)) : '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @php $status = $item->status_sse ?? 'aktif'; @endphp
                                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold
                                            {{ $status === 'early_release' ? 'bg-emerald-100 text-emerald-700' : ($status === 'release' ? 'bg-royal/10 text-royal' : ($status === 'perpanjang' ? 'bg-flare/10 text-flare' : 'bg-chalk-soft text-midnight')) }}">
                                            {{ strtoupper(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if($item->verified_at)
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Terverifikasi</span>
                                        @elseif($item->submitted_at)
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Menunggu Admin</span>
                                        @elseif($item->evaluator_id)
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-royal/10 text-royal">Draft</span>
                                        @else
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-chalk-soft text-slatebrand">Belum Dimulai</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('evaluasi.sse', $item->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white/80 border border-chalk-soft hover:border-royal text-xs font-bold text-royal hover:text-midnight transition">
                                            @if($item->verified_at || $item->submitted_at)
                                                Lihat Evaluasi →
                                            @elseif($item->evaluator_id)
                                                Lanjutkan Progres →
                                            @else
                                                Isi Evaluasi →
                                            @endif
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-10 px-6 text-center text-slatebrand text-sm">
                                        Belum ada mentee yang ditugaskan kepada Anda.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="mentorEmptySearchRow" class="hidden">
                                <td colspan="9" class="py-10 px-6 text-center text-slatebrand text-sm">
                                    Tidak ada mentee yang cocok dengan filter pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <script>
        let currentMentorStage = '';

        function quickFilterMentorStage(stage) {
            currentMentorStage = stage;
            const tableSection = document.getElementById('tabel-mentor-mentee');
            if (window.__applyMentorFilter) {
                window.__applyMentorFilter();
            }
            if (tableSection) {
                tableSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('mentorDashSearchInput');
            const pills = document.querySelectorAll('#mentorStagePills .mentor-pill');
            const rows = document.querySelectorAll('.mentor-mentee-row');
            const emptyRow = document.getElementById('mentorEmptySearchRow');

            function applyFilter() {
                const q = (searchInput.value || '').trim().toLowerCase();
                let visible = 0;
                rows.forEach(function (row) {
                    const matchText = !q || (row.dataset.search || '').includes(q);
                    const matchStage = !currentMentorStage || row.dataset.stage === currentMentorStage;
                    const show = matchText && matchStage;
                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                pills.forEach(function (pill) {
                    const active = pill.dataset.stage === currentMentorStage;
                    pill.classList.toggle('ring-2', active);
                    pill.classList.toggle('ring-royal/40', active);
                });
                if (emptyRow && rows.length > 0) {
                    emptyRow.classList.toggle('hidden', visible > 0);
                }
            }

            window.__applyMentorFilter = applyFilter;

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    currentMentorStage = this.dataset.stage;
                    applyFilter();
                });
            });

            if (searchInput) searchInput.addEventListener('input', applyFilter);
            applyFilter();
        });
    </script>

    @include('partials.logout-modal')

</body>
</html>
