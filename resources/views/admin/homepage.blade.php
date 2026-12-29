<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin HSE - SSE Mentoring System</title>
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-midnight truncate">Dashboard Admin HSE</h1>
                    <p class="text-xs text-slatebrand truncate">Monitoring Short Service Employee • TKO F002</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('mentees.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/80 border border-chalk-soft text-xs font-bold text-midnight hover:bg-white transition">
                    + Mentee
                </a>
                <a href="{{ route('evaluasi.sse') }}" class="inline-flex items-center gap-2 bg-flare hover:bg-flare-soft text-white text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="hidden sm:inline">Evaluasi F002</span>
                    <span class="sm:hidden">F002</span>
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

            <!-- Bento Header Grid -->
            <section class="grid lg:grid-cols-12 gap-5 items-stretch">
                <!-- Greeting Card (5 cols) -->
                <div class="lg:col-span-5 relative overflow-hidden bg-gradient-to-br from-midnight via-midnight-soft to-royal text-white rounded-[28px] p-6 sm:p-7 shadow-xl border border-white/15 flex flex-col justify-between">
                    <div class="absolute -bottom-10 -right-10 w-44 h-44 bg-flare/25 rounded-full pointer-events-none blur-2xl"></div>
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-2 bg-white/12 backdrop-blur-md border border-white/15 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider mb-3">
                            <span class="w-2 h-2 rounded-full bg-flare"></span>
                            Admin HSE Workspace
                        </span>
                        <h2 class="text-2xl font-extrabold leading-snug">Halo, {{ $user->name ?? 'Admin' }}</h2>
                        <p class="text-xs sm:text-sm text-chalk-soft/85 mt-2 leading-relaxed">
                            Pantau progres pelatihan wajib dari Mentor, verifikasi form F002, dan kelola dokumen kelulusan SSE.
                        </p>
                    </div>

                    <div class="relative z-10 mt-6 flex flex-wrap items-center gap-2.5">
                        @if($menungguVerifikasi > 0)
                            <button type="button" onclick="quickFilterStage('menunggu_verifikasi')" class="inline-flex items-center gap-2 bg-amber-400/20 hover:bg-amber-400/30 border border-amber-300/40 text-amber-100 text-xs font-bold px-3.5 py-2 rounded-xl transition">
                                <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse"></span>
                                {{ $menungguVerifikasi }} Perlu Verifikasi
                            </button>
                        @endif
                        <a href="{{ route('evaluasi.sse') }}" class="inline-flex items-center gap-1.5 bg-white text-midnight hover:bg-chalk-soft text-xs font-extrabold px-4 py-2 rounded-xl shadow-sm transition">
                            Buka Form F002 →
                        </a>
                    </div>
                </div>

                <!-- Interactive Bento Stat Cluster (7 cols) -->
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <button type="button" onclick="quickFilterStage('')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-royal/12 text-royal flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <span class="text-[10px] font-bold text-slatebrand uppercase">Semua</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-2xl sm:text-3xl font-extrabold text-midnight">{{ $totalMentee }}</p>
                            <p class="text-xs font-bold text-slatebrand mt-0.5">Total Mentee</p>
                        </div>
                    </button>

                    <button type="button" onclick="quickFilterStage('menunggu_verifikasi')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <span class="text-[10px] font-bold text-amber-700 uppercase">Antrian</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-2xl sm:text-3xl font-extrabold text-midnight">{{ $menungguVerifikasi }}</p>
                            <p class="text-xs font-bold text-slatebrand mt-0.5">Menunggu Verifikasi</p>
                        </div>
                    </button>

                    <button type="button" onclick="quickFilterStage('terverifikasi')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <span class="text-[10px] font-bold text-emerald-700 uppercase">Lulus</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-2xl sm:text-3xl font-extrabold text-midnight">{{ $totalRelease }}</p>
                            <p class="text-xs font-bold text-slatebrand mt-0.5">Lulus / Release</p>
                        </div>
                    </button>

                    <button type="button" onclick="quickFilterStage('draft')" class="text-left hover-card glass-panel rounded-[24px] p-5 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="w-10 h-10 rounded-2xl bg-midnight/10 text-midnight flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </span>
                            <span class="text-[10px] font-bold text-slatebrand uppercase">Perpanjang: {{ $totalPerpanjang }}</span>
                        </div>
                        <div class="mt-4">
                            <p class="text-2xl sm:text-3xl font-extrabold text-midnight">{{ $totalAktif }}</p>
                            <p class="text-xs font-bold text-slatebrand mt-0.5">Sedang Aktif</p>
                        </div>
                    </button>

                    <a href="{{ route('mentors.index') }}" class="col-span-2 sm:col-span-2 hover-card glass-panel rounded-[24px] p-5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="w-11 h-11 rounded-2xl bg-flare/12 text-flare flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-2xl font-extrabold text-midnight">{{ $totalMentor }}</p>
                                <p class="text-xs font-bold text-slatebrand">Total Mentor Pembimbing</p>
                            </div>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-white/80 border border-chalk-soft text-xs font-bold text-royal shrink-0">Kelola →</span>
                    </a>
                </div>
            </section>

            <!-- Tabel Data Mentee -->
            <section id="tabel-mentee" class="glass-panel rounded-[28px] overflow-hidden">
                <div class="px-6 py-5 border-b border-chalk-soft/80 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-extrabold text-midnight">Daftar Mentee (Short Service Employee)</h3>
                            <p class="text-xs text-slatebrand mt-0.5">Klik baris kartu atau filter di bawah untuk menyaring data secara instan</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <input id="adminSearchInput" type="search" placeholder="Cari nama, jabatan, no. kru..."
                                class="bg-white/85 border border-chalk-soft rounded-xl px-3.5 py-2 text-xs text-midnight placeholder:text-slatebrand focus:outline-none focus:border-royal w-full sm:w-60">
                            <button type="button" id="adminResetFilter" class="hidden px-3 py-2 rounded-xl border border-chalk-soft bg-white/80 text-xs font-bold text-slatebrand hover:text-midnight transition">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Cute Stage Filter Pills -->
                    <div class="flex flex-wrap items-center gap-2" id="adminStagePills">
                        <button type="button" data-stage="" class="stage-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-midnight text-white transition">Semua</button>
                        <button type="button" data-stage="menunggu_verifikasi" class="stage-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-amber-700 border border-amber-200 hover:bg-amber-50 transition">Menunggu Verifikasi</button>
                        <button type="button" data-stage="draft" class="stage-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-royal border border-royal/20 hover:bg-royal/5 transition">Progres (Draft)</button>
                        <button type="button" data-stage="terverifikasi" class="stage-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-emerald-700 border border-emerald-200 hover:bg-emerald-50 transition">Terverifikasi</button>
                        <button type="button" data-stage="belum_dimulai" class="stage-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-slatebrand border border-chalk-soft hover:bg-white transition">Belum Dimulai</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white/60 text-midnight text-xs uppercase tracking-wider border-b border-chalk-soft/70">
                            <tr>
                                <th class="py-3.5 px-6">Nama SSE</th>
                                <th class="py-3.5 px-4">Jabatan</th>
                                <th class="py-3.5 px-4">No. Kru</th>
                                <th class="py-3.5 px-4">Mentor</th>
                                <th class="py-3.5 px-4 text-center">Progres &amp; Skor F002</th>
                                <th class="py-3.5 px-4 text-center">Status Verifikasi</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="adminTableBody" class="divide-y divide-chalk-soft/70">
                            @forelse($mentees as $item)
                                @php
                                    $pelatihanArr = is_string($item->pelatihan_mandatory) ? json_decode($item->pelatihan_mandatory, true) : ($item->pelatihan_mandatory ?? []);
                                    $pelatihanCount = is_array($pelatihanArr) ? count($pelatihanArr) : 0;
                                    $progressPct = $item->evaluator_id ? (int) round(($pelatihanCount / 7) * 100) : 0;
                                    $stageKey = $item->verified_at
                                        ? 'terverifikasi'
                                        : ($item->submitted_at
                                            ? 'menunggu_verifikasi'
                                            : ($item->evaluator_id ? 'draft' : 'belum_dimulai'));
                                @endphp
                                <tr class="admin-mentee-row hover:bg-white/65 transition"
                                    data-search="{{ strtolower(($item->mentee_name ?? '') . ' ' . ($item->jabatan_sse ?? '') . ' ' . ($item->no_kru ?? '') . ' ' . ($item->mentor_name ?? '')) }}"
                                    data-stage="{{ $stageKey }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <span class="w-9 h-9 rounded-2xl bg-royal/10 text-royal font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($item->mentee_name ?? 'S', 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="font-bold text-midnight">{{ $item->mentee_name ?? '-' }}</p>
                                                <p class="text-[11px] text-slatebrand">Mulai: {{ $item->start_sse ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-slatebrand font-medium">{{ $item->jabatan_sse ?? $item->mentee_jabatan ?? '-' }}</td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $item->no_kru ?? '-' }}</td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $item->mentor_name ?? 'Belum dipilih' }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="inline-flex flex-col items-center gap-1">
                                            <span class="text-xs font-bold text-midnight">{{ $item->evaluator_id ? $pelatihanCount . '/7 Pelatihan' : '0/7 Pelatihan' }}</span>
                                            <div class="w-24 h-1.5 rounded-full bg-chalk-soft overflow-hidden">
                                                <div class="h-full rounded-full {{ $progressPct === 100 ? 'bg-emerald-500' : 'bg-royal' }}" style="width: {{ $progressPct }}%"></div>
                                            </div>
                                            <span class="text-[11px] text-slatebrand">Skor: <strong class="text-midnight">{{ $item->skor_total !== null ? $item->skor_total : '-' }}</strong></span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if($item->verified_at)
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Terverifikasi</span>
                                        @elseif($item->submitted_at)
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Menunggu Verifikasi</span>
                                        @elseif($item->evaluator_id)
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-royal/10 text-royal">Progres (Draft)</span>
                                        @else
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-chalk-soft text-slatebrand">Belum Dimulai</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @php $status = $item->status_sse ?? 'aktif'; @endphp
                                        @if($status === 'early_release')
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Early Release</span>
                                        @elseif($status === 'release')
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-royal/10 text-royal">Release</span>
                                        @elseif($status === 'perpanjang')
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-flare/10 text-flare">Perpanjang</span>
                                        @else
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-chalk-soft text-midnight">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="{{ route('evaluasi.sse', $item->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white/80 border border-chalk-soft hover:border-royal text-xs font-bold text-royal hover:text-midnight transition">
                                            @if($item->verified_at)
                                                Lihat / Cetak →
                                            @elseif($item->submitted_at)
                                                Verifikasi →
                                            @else
                                                Evaluasi →
                                            @endif
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-10 px-6 text-center text-slatebrand text-sm">
                                        Belum ada data mentee di tabel <code class="bg-chalk-soft px-1.5 py-0.5 rounded">sse_profiles</code>.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="adminEmptyFilterRow" class="hidden">
                                <td colspan="8" class="py-10 px-6 text-center text-slatebrand text-sm">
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
        let currentStageFilter = '';

        function quickFilterStage(stage) {
            currentStageFilter = stage;
            const tableSection = document.getElementById('tabel-mentee');
            if (window.__applyAdminFilter) {
                window.__applyAdminFilter();
            }
            if (tableSection) {
                tableSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('adminSearchInput');
            const resetBtn = document.getElementById('adminResetFilter');
            const pills = document.querySelectorAll('#adminStagePills .stage-pill');
            const rows = document.querySelectorAll('.admin-mentee-row');
            const emptyRow = document.getElementById('adminEmptyFilterRow');

            function updatePillStyles() {
                pills.forEach(function (pill) {
                    const active = pill.dataset.stage === currentStageFilter;
                    pill.classList.toggle('ring-2', active);
                    pill.classList.toggle('ring-royal/40', active);
                    pill.classList.toggle('shadow-sm', active);
                });
            }

            function applyFilter() {
                const q = (searchInput.value || '').trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const matchText = !q || (row.dataset.search || '').includes(q);
                    const matchStage = !currentStageFilter || row.dataset.stage === currentStageFilter;
                    const show = matchText && matchStage;
                    row.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                updatePillStyles();

                if (resetBtn) {
                    resetBtn.classList.toggle('hidden', !q && !currentStageFilter);
                }
                if (emptyRow && rows.length > 0) {
                    emptyRow.classList.toggle('hidden', visibleCount > 0);
                }
            }

            window.__applyAdminFilter = applyFilter;

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    currentStageFilter = this.dataset.stage;
                    applyFilter();
                });
            });

            if (searchInput) searchInput.addEventListener('input', applyFilter);
            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    currentStageFilter = '';
                    applyFilter();
                });
            }

            updatePillStyles();
        });
    </script>

    @include('partials.logout-modal')

</body>
</html>
