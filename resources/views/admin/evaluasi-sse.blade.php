@php
    $currentUser = auth()->user();
    $isMentor = $currentUser && $currentUser->isMentor();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Evaluasi TKO F002 - SSE Mentoring System</title>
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
    <style>
        @media print {
            aside, header, .no-print { display: none !important; }
            .print-only { display: block !important; }
            body, body.glass-canvas { background: #fff !important; background-image: none !important; display: block !important; }
            main { padding: 0 !important; max-width: 100% !important; }
            .print-card, .glass-panel {
                background: #fff !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                break-inside: avoid;
            }
        }
    </style>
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-midnight truncate">Formulir Evaluasi TKO F002</h1>
                    <p class="text-xs text-slatebrand truncate">TKO No. B08-012/PHR85530/2022-S9-F002 Rev.1</p>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                @if(!$isMentor)
                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-midnight hover:bg-royal text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak / PDF
                    </button>
                @endif
            </div>
        </header>

        <main class="p-4 sm:p-6 space-y-6 max-w-5xl w-full mx-auto">

            @if(session('success'))
                <div class="no-print glass-panel border-emerald-200 bg-emerald-50/85 text-emerald-700 px-5 py-3.5 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="no-print glass-panel border-red-200 bg-red-50/85 text-red-700 px-5 py-3.5 rounded-2xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Pilih Mentee -->
            <div class="no-print glass-panel rounded-[24px] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold text-midnight">Pilih Pekerja Baru (SSE)</p>
                    <p class="text-xs text-slatebrand">
                        {{ $isMentor ? 'Menampilkan mentee bimbingan Anda' : 'Ganti mentee untuk melihat atau memverifikasi formulir evaluasinya' }}
                    </p>
                </div>
                <select id="menteeSelector" data-base-url="{{ route('evaluasi.sse') }}" class="bg-white/85 rounded-xl border border-chalk-soft px-4 py-2.5 text-sm font-semibold text-midnight focus:border-royal focus:outline-none min-w-[260px]">
                    @forelse($allMentees as $m)
                        <option value="{{ $m->id }}" {{ $selectedProfile && $selectedProfile->id == $m->id ? 'selected' : '' }}>
                            {{ $m->mentee_name ?? 'Mentee #' . $m->id }} — {{ $m->jabatan_sse ?? '-' }}
                        </option>
                    @empty
                        <option value="">Belum ada data mentee</option>
                    @endforelse
                </select>
            </div>

            @if($selectedProfile)
                @php
                    $checkedPelatihan = $errors->any()
                        ? old('pelatihan_mandatory', [])
                        : ($savedPelatihan ?? []);
                    if (!is_array($checkedPelatihan)) {
                        $checkedPelatihan = [];
                    }
                    $isVerified = (bool) ($evaluation && $evaluation->verified_at);
                    $isSubmitted = (bool) ($evaluation && $evaluation->submitted_at);
                    $isDraft = (bool) ($evaluation && !$isSubmitted && !$isVerified);
                    $isReadOnly = $isVerified || ($isMentor && $isSubmitted) || (!$isMentor && !$isSubmitted);
                    $roAttr = $isReadOnly ? 'disabled' : '';
                    $roClass = $isReadOnly ? 'bg-chalk-soft/45 text-slatebrand cursor-not-allowed' : 'bg-white/85';
                    $currentStage = $isVerified ? 4 : ($isSubmitted ? 3 : ($isDraft ? 2 : 1));
                @endphp

                <!-- 4-Step Visual Stage Stepper -->
                <section class="no-print glass-panel rounded-[24px] p-4 sm:p-5">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div class="rounded-2xl px-3.5 py-2.5 border {{ $currentStage >= 1 ? 'bg-midnight/8 border-midnight/20 text-midnight' : 'bg-white/50 border-chalk-soft text-slatebrand' }}">
                            <p class="font-extrabold">1. Belum Dimulai</p>
                            <p class="text-[11px] opacity-80">Menunggu pengisian</p>
                        </div>
                        <div class="rounded-2xl px-3.5 py-2.5 border {{ $currentStage >= 2 ? 'bg-royal/10 border-royal/25 text-royal' : 'bg-white/50 border-chalk-soft text-slatebrand' }}">
                            <p class="font-extrabold">2. Progres (Draft)</p>
                            <p class="text-[11px] opacity-80">Pengisian bertahap</p>
                        </div>
                        <div class="rounded-2xl px-3.5 py-2.5 border {{ $currentStage >= 3 ? 'bg-amber-100/80 border-amber-300 text-amber-800' : 'bg-white/50 border-chalk-soft text-slatebrand' }}">
                            <p class="font-extrabold">3. Menunggu Verifikasi</p>
                            <p class="text-[11px] opacity-80">Dikirim ke Admin HSE</p>
                        </div>
                        <div class="rounded-2xl px-3.5 py-2.5 border {{ $currentStage >= 4 ? 'bg-emerald-100/90 border-emerald-300 text-emerald-800' : 'bg-white/50 border-chalk-soft text-slatebrand' }}">
                            <p class="font-extrabold">4. Terverifikasi</p>
                            <p class="text-[11px] opacity-80">Sah &amp; terkunci</p>
                        </div>
                    </div>
                </section>

                @if($isVerified)
                    <div class="no-print glass-panel border-emerald-200 bg-emerald-50/85 text-emerald-800 px-5 py-3.5 rounded-2xl text-sm font-semibold">
                        Evaluasi F002 ini sudah terverifikasi dan terkunci (read-only). Anda masih dapat menggunakan tombol Cetak / PDF.
                    </div>
                @elseif($isMentor && $isSubmitted)
                    <div class="no-print glass-panel border-amber-200 bg-amber-50/85 text-amber-800 px-5 py-3.5 rounded-2xl text-sm font-semibold">
                        Evaluasi F002 sudah dikirim ke Admin HSE dan sedang menunggu verifikasi (read-only).
                    </div>
                @elseif(!$isMentor && !$isSubmitted)
                    <div class="no-print glass-panel border-amber-200 bg-amber-50/85 text-amber-800 px-5 py-3.5 rounded-2xl text-sm font-semibold">
                        Menunggu Mentor menyelesaikan dan mengirim evaluasi terlebih dahulu. Form ini tampil read-only hingga Mentor mengirim evaluasi final.
                    </div>
                @endif

                <form id="evaluasiForm" method="POST" action="{{ route('evaluasi.sse.store', $selectedProfile->id) }}" class="space-y-6">
                    @csrf

                    <!-- Kop & Identitas Mentee -->
                    <section class="print-card glass-panel rounded-[26px] p-6 space-y-5">
                        <div class="flex items-start justify-between border-b border-chalk-soft/80 pb-4">
                            <div>
                                <h2 class="text-lg font-extrabold text-midnight">Evaluasi Short Service Employee (SSE)</h2>
                                <p class="text-xs text-slatebrand">TKO No. B08-012/PHR85530/2022-S9-F002 Rev.1</p>
                                @if($evaluation)
                                    <p class="text-[11px] text-slatebrand mt-1">
                                        Dievaluasi oleh: <strong class="text-midnight">{{ $evaluation->evaluator->name ?? '-' }}</strong>
                                        @if($evaluation->verified_at)
                                            • <span class="text-emerald-700 font-semibold">Terverifikasi (Terkunci)</span> oleh <strong>{{ $evaluation->verifier->name ?? 'Admin HSE' }}</strong> ({{ $evaluation->verified_at->format('d M Y H:i') }})
                                        @elseif($evaluation->submitted_at)
                                            • <span class="text-amber-600 font-semibold">Menunggu Verifikasi Admin HSE</span> (Dikirim {{ $evaluation->submitted_at->format('d M Y H:i') }})
                                        @else
                                            • <span class="text-royal font-semibold">Progres (Draft)</span>
                                        @endif
                                    </p>
                                @else
                                    <p class="text-[11px] text-slatebrand mt-1">Status Evaluasi: <strong class="text-midnight">Belum Dimulai</strong></p>
                                @endif
                            </div>
                            <img src="{{ asset('images/logo pertamina.png') }}" alt="Pertamina Drilling" class="h-10 w-auto object-contain">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                            <div>
                                <p class="text-[11px] font-bold uppercase text-slatebrand">Nama SSE</p>
                                <p class="font-bold text-midnight">{{ $selectedProfile->mentee_name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase text-slatebrand">Jabatan</p>
                                <p class="font-bold text-midnight">{{ $selectedProfile->jabatan_sse ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase text-slatebrand">No. Kru</p>
                                <p class="font-bold text-midnight">{{ $selectedProfile->no_kru ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase text-slatebrand">Mentor</p>
                                <p class="font-bold text-midnight">{{ $selectedProfile->mentor_name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase text-slatebrand">Mulai SSE</p>
                                <p class="font-bold text-midnight">{{ $selectedProfile->start_sse ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slatebrand mb-1">Tanggal Evaluasi</label>
                                <input type="date" name="tanggal_evaluasi" {{ $roAttr }} value="{{ old('tanggal_evaluasi', $evaluation->tanggal_evaluasi ?? now()->toDateString()) }}" class="w-full rounded-xl border border-chalk-soft px-3 py-1.5 text-sm focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                        </div>
                    </section>

                    <!-- 1. Pelatihan Mandatory -->
                    <section class="print-card glass-panel rounded-[26px] p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <h3 class="text-sm font-extrabold text-midnight uppercase tracking-wider">1. Checklist Pelatihan Mandatory</h3>
                            <span id="pelatihanCounterBadge" class="no-print px-3 py-1 rounded-full bg-royal/10 text-royal text-xs font-extrabold">
                                {{ count($checkedPelatihan) }} / {{ count($pelatihanList) }} Selesai
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($pelatihanList as $pelatihan)
                                <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-chalk-soft/90 {{ $isReadOnly ? 'bg-chalk-soft/30 cursor-not-allowed' : 'bg-white/65 hover:bg-white/95 cursor-pointer' }} transition">
                                    <input type="checkbox" name="pelatihan_mandatory[]" value="{{ $pelatihan }}" {{ $roAttr }}
                                        {{ in_array($pelatihan, $checkedPelatihan, true) ? 'checked' : '' }}
                                        class="pelatihan-checkbox w-4 h-4 accent-royal rounded">
                                    <span class="text-sm font-medium text-midnight">{{ $pelatihan }}</span>
                                </label>
                            @endforeach
                        </div>
                    </section>

                    <!-- 2. Penilaian Kompetensi Umum -->
                    <section class="print-card glass-panel rounded-[26px] p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <h3 class="text-sm font-extrabold text-midnight uppercase tracking-wider">2. Penilaian Kompetensi Umum (0–100)</h3>
                            <span id="liveAverageBadge" class="px-3.5 py-1 rounded-full bg-royal/10 text-royal text-xs font-extrabold">
                                @if($evaluation && $evaluation->skor_total !== null)
                                    Rata-rata: {{ $evaluation->skor_total }}
                                @else
                                    Rata-rata: -
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">Komunikasi</label>
                                <input type="number" min="0" max="100" name="skor_komunikasi" {{ $roAttr }} value="{{ old('skor_komunikasi', $evaluation->skor_komunikasi ?? '') }}" class="score-input w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm font-semibold focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">Kesadaran K3</label>
                                <input type="number" min="0" max="100" name="skor_k3" {{ $roAttr }} value="{{ old('skor_k3', $evaluation->skor_k3 ?? '') }}" class="score-input w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm font-semibold focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">Teknis Kerja</label>
                                <input type="number" min="0" max="100" name="skor_teknis" {{ $roAttr }} value="{{ old('skor_teknis', $evaluation->skor_teknis ?? '') }}" class="score-input w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm font-semibold focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">Kedisiplinan</label>
                                <input type="number" min="0" max="100" name="skor_disiplin" {{ $roAttr }} value="{{ old('skor_disiplin', $evaluation->skor_disiplin ?? '') }}" class="score-input w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm font-semibold focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                        </div>
                    </section>

                    <!-- 3. Sertifikat Khusus -->
                    <section class="print-card glass-panel rounded-[26px] p-6">
                        <h3 class="text-sm font-extrabold text-midnight uppercase tracking-wider mb-4">3. Sertifikat Khusus (Opsional)</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">Nama Sertifikat</label>
                                <input type="text" name="nama_sertifikat" {{ $roAttr }} value="{{ old('nama_sertifikat', $evaluation->nama_sertifikat ?? '') }}" placeholder="Contoh: SIO Forklift / Migas" class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">Berlaku s/d (Expired Date)</label>
                                <input type="date" name="tgl_berlaku_sertifikat" {{ $roAttr }} value="{{ old('tgl_berlaku_sertifikat', $evaluation->tgl_berlaku_sertifikat ?? '') }}" class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none {{ $roClass }}">
                            </div>
                        </div>
                    </section>

                    <!-- 4. Keputusan & Approval -->
                    <section class="print-card glass-panel rounded-[26px] p-6 space-y-4">
                        <h3 class="text-sm font-extrabold text-midnight uppercase tracking-wider">4. Catatan &amp; Keputusan Akhir</h3>
                        <div>
                            <label class="block text-xs font-bold text-midnight mb-1">Catatan Evaluator</label>
                            <textarea name="catatan_evaluator" rows="3" {{ $roAttr }} class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none {{ $roClass }}">{{ old('catatan_evaluator', $evaluation->catatan_evaluator ?? '') }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-midnight mb-1">
                                    {{ $isMentor ? 'Rekomendasi Status SSE' : 'Keputusan Status SSE (Final)' }}
                                </label>
                                @php $rek = old('rekomendasi_status', $evaluation->rekomendasi_status ?? $selectedProfile->status_sse ?? 'aktif'); @endphp
                                <select name="rekomendasi_status" required {{ $roAttr }} class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm font-semibold focus:border-royal focus:outline-none {{ $roClass }}">
                                    <option value="aktif" {{ $rek === 'aktif' ? 'selected' : '' }}>Aktif (Masih Mentoring)</option>
                                    <option value="release" {{ $rek === 'release' ? 'selected' : '' }}>Release (Lulus)</option>
                                    <option value="early_release" {{ $rek === 'early_release' ? 'selected' : '' }}>Early Release</option>
                                    <option value="perpanjang" {{ $rek === 'perpanjang' ? 'selected' : '' }}>Perpanjang</option>
                                </select>
                            </div>
                            <div class="no-print">
                                <label class="block text-xs font-bold text-midnight mb-1">Rig Supt</label>
                                <input type="text" id="input_approval_rig_supt" name="approval_rig_supt" value="{{ old('approval_rig_supt', $evaluation->approval_rig_supt ?? '') }}"
                                    {{ $isMentor || $isReadOnly ? 'disabled' : '' }}
                                    placeholder="{{ $isMentor ? 'Diisi Admin HSE' : 'Nama approver' }}"
                                    class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none {{ $isMentor || $isReadOnly ? 'bg-chalk-soft/45 text-slatebrand cursor-not-allowed' : 'bg-white/85' }}">
                            </div>
                            <div class="no-print">
                                <label class="block text-xs font-bold text-midnight mb-1">WSR</label>
                                <input type="text" id="input_approval_wsr" name="approval_wsr" value="{{ old('approval_wsr', $evaluation->approval_wsr ?? '') }}"
                                    {{ $isMentor || $isReadOnly ? 'disabled' : '' }}
                                    placeholder="{{ $isMentor ? 'Diisi Admin HSE' : 'Nama approver' }}"
                                    class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none {{ $isMentor || $isReadOnly ? 'bg-chalk-soft/45 text-slatebrand cursor-not-allowed' : 'bg-white/85' }}">
                            </div>
                            <div class="no-print">
                                <label class="block text-xs font-bold text-midnight mb-1">PHR</label>
                                <input type="text" id="input_approval_phr" name="approval_phr" value="{{ old('approval_phr', $evaluation->approval_phr ?? '') }}"
                                    {{ $isMentor || $isReadOnly ? 'disabled' : '' }}
                                    placeholder="{{ $isMentor ? 'Diisi Admin HSE' : 'Nama approver' }}"
                                    class="w-full rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none {{ $isMentor || $isReadOnly ? 'bg-chalk-soft/45 text-slatebrand cursor-not-allowed' : 'bg-white/85' }}">
                            </div>
                        </div>
                        @if(!$isMentor)
                            <p class="no-print text-[11px] text-slatebrand">
                                Nama pada kolom Rig Supt, WSR, dan PHR otomatis terhubung ke template tanda tangan (Acknowledge) saat dicetak / export PDF.
                            </p>
                        @endif
                    </section>

                    <!-- Template Tanda Tangan & Acknowledge (Khusus Cetak / PDF) -->
                    @php
                        $rigSuptPrint = old('approval_rig_supt', $evaluation->approval_rig_supt ?? '');
                        $wsrPrint = old('approval_wsr', $evaluation->approval_wsr ?? '');
                        $phrPrint = old('approval_phr', $evaluation->approval_phr ?? '');
                    @endphp
                    <section class="print-only hidden print-card bg-white border border-chalk-soft rounded-2xl p-6 space-y-5">
                        <div class="text-xs text-slatebrand border-b border-chalk-soft pb-3 flex flex-wrap items-center justify-between gap-2">
                            <span>Rekomendasi / Status Akhir: <strong class="text-midnight">{{ strtoupper(str_replace('_', ' ', $rek)) }}</strong></span>
                            <span>Skor Rata-rata Kompetensi: <strong class="text-midnight">{{ $evaluation && $evaluation->skor_total !== null ? $evaluation->skor_total : '-' }}</strong></span>
                        </div>

                        <table class="w-full text-center text-xs border-collapse">
                            <thead>
                                <tr>
                                    <th class="w-1/5 pb-2 font-extrabold text-midnight">Mentee</th>
                                    <th class="w-1/5 pb-2 font-extrabold text-midnight">Mentor</th>
                                    <th colspan="3" class="w-3/5 pb-2 font-extrabold text-midnight border-b border-chalk-soft">Acknowledge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="pt-14 px-2 align-bottom">
                                        <p class="font-semibold text-midnight border-b border-midnight/50 pb-1 mx-1">
                                            ( {{ $selectedProfile->mentee_name ?? '........................' }} )
                                        </p>
                                        <p class="text-[11px] text-slatebrand mt-1">SSE / Pekerja Baru</p>
                                    </td>
                                    <td class="pt-14 px-2 align-bottom">
                                        <p class="font-semibold text-midnight border-b border-midnight/50 pb-1 mx-1">
                                            ( {{ $selectedProfile->mentor_name ?? '........................' }} )
                                        </p>
                                        <p class="text-[11px] text-slatebrand mt-1">Mentor Lapangan</p>
                                    </td>
                                    <td class="pt-14 px-2 align-bottom">
                                        <p class="font-semibold text-midnight border-b border-midnight/50 pb-1 mx-1">
                                            ( <span id="print_rig_supt">{{ $rigSuptPrint ?: '........................' }}</span> )
                                        </p>
                                        <p class="text-[11px] text-slatebrand mt-1">Rig Supt</p>
                                    </td>
                                    <td class="pt-14 px-2 align-bottom">
                                        <p class="font-semibold text-midnight border-b border-midnight/50 pb-1 mx-1">
                                            ( <span id="print_wsr">{{ $wsrPrint ?: '........................' }}</span> )
                                        </p>
                                        <p class="text-[11px] text-slatebrand mt-1">WSR</p>
                                    </td>
                                    <td class="pt-14 px-2 align-bottom">
                                        <p class="font-semibold text-midnight border-b border-midnight/50 pb-1 mx-1">
                                            ( <span id="print_phr">{{ $phrPrint ?: '........................' }}</span> )
                                        </p>
                                        <p class="text-[11px] text-slatebrand mt-1">PHR</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </section>

                    @if($isMentor && !$isReadOnly)
                        <div class="no-print flex flex-wrap items-center justify-end gap-3">
                            <button type="submit" name="action" value="draft" class="px-6 py-3 rounded-2xl border border-royal bg-white/80 text-royal hover:bg-white text-sm font-bold transition">
                                Simpan Progres
                            </button>
                            <button type="submit" name="action" value="submit" class="bg-flare hover:bg-flare-soft text-white text-sm font-bold px-8 py-3 rounded-2xl shadow-sm transition">
                                Kirim Evaluasi ke Admin
                            </button>
                        </div>
                    @elseif(!$isMentor && !$isVerified)
                        <div class="no-print flex flex-wrap items-center justify-end gap-3">
                            @if(!$isSubmitted)
                                <p class="text-xs font-semibold text-amber-700 bg-amber-50/90 border border-amber-200 px-4 py-2.5 rounded-xl">
                                    Menunggu Mentor menyelesaikan dan mengirim evaluasi terlebih dahulu.
                                </p>
                                <button type="button" disabled class="bg-chalk-soft text-slatebrand text-sm font-bold px-8 py-3 rounded-2xl cursor-not-allowed">
                                    Verifikasi &amp; Sahkan
                                </button>
                            @else
                                <button type="submit" class="bg-flare hover:bg-flare-soft text-white text-sm font-bold px-8 py-3 rounded-2xl shadow-sm transition">
                                    Verifikasi &amp; Sahkan
                                </button>
                            @endif
                        </div>
                    @endif
                </form>
            @else
                <div class="glass-panel rounded-[26px] p-10 text-center text-slatebrand text-sm">
                    @if($isMentor)
                        Belum ada mentee yang ditugaskan kepada Anda.
                    @else
                        Belum ada data mentee. Silakan tambahkan mentee terlebih dahulu di menu <strong>Data Mentee (SSE)</strong>.
                    @endif
                </div>
            @endif
        </main>
    </div>

    <!-- Modal Sukses Simpan / Verifikasi -->
    @if(session('success'))
        <div id="successModal" class="fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4 no-print">
            <div class="glass-modal rounded-3xl max-w-md w-full p-6 sm:p-7 text-center space-y-4">
                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-extrabold text-midnight">
                        {{ $isMentor ? 'Evaluasi Berhasil Dikirim!' : 'Verifikasi Mentee Berhasil!' }}
                    </h3>
                    <p class="text-sm text-slatebrand mt-1">
                        {{ session('success') }}
                    </p>
                    @if($selectedProfile)
                        <div class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-chalk-soft/60 text-xs font-semibold text-midnight">
                            <span>{{ $selectedProfile->mentee_name ?? '-' }}</span>
                            <span class="text-slatebrand">•</span>
                            <span class="text-royal">{{ strtoupper(str_replace('_', ' ', $selectedProfile->status_sse ?? 'aktif')) }}</span>
                        </div>
                    @endif
                </div>
                <div class="flex justify-center gap-3 pt-2">
                    <button type="button" id="btnCloseSuccessModal" class="px-5 py-2.5 rounded-xl border border-chalk-soft bg-white/75 text-sm font-bold text-midnight hover:bg-chalk-soft transition">
                        Tutup
                    </button>
                    <a href="{{ route($isMentor ? 'mentor.dashboard' : 'dashboard') }}" class="px-5 py-2.5 rounded-xl bg-royal hover:bg-midnight text-white text-sm font-bold transition">
                        Ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Keluar Tanpa Menyimpan -->
    <div id="unsavedModal" class="hidden fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4 no-print">
        <div class="glass-modal rounded-3xl max-w-md w-full p-6 sm:p-7 text-center space-y-4">
            <div class="w-12 h-12 rounded-full bg-flare/10 text-flare flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-midnight">Batalkan Pengisian Formulir?</h3>
                <p class="text-sm text-slatebrand mt-1">
                    Perubahan evaluasi yang sudah Anda isi belum disimpan. Jika pindah halaman sekarang, data yang baru diubah akan hilang.
                </p>
            </div>
            <div class="flex justify-center gap-3 pt-2">
                <button type="button" id="btnStayPage" class="px-5 py-2.5 rounded-xl border border-chalk-soft bg-white/75 text-sm font-bold text-midnight hover:bg-chalk-soft transition">
                    Lanjut Mengisi
                </button>
                <button type="button" id="btnLeavePage" class="px-5 py-2.5 rounded-xl bg-flare hover:bg-flare-soft text-white text-sm font-bold transition">
                    Ya, Tinggalkan
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const successModal = document.getElementById('successModal');
            const btnCloseSuccessModal = document.getElementById('btnCloseSuccessModal');
            if (successModal) {
                const closeSuccessModal = () => successModal.classList.add('hidden');
                if (btnCloseSuccessModal) {
                    btnCloseSuccessModal.addEventListener('click', closeSuccessModal);
                }
                successModal.addEventListener('click', function (e) {
                    if (e.target === successModal) closeSuccessModal();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') closeSuccessModal();
                });
            }

            const checkboxes = document.querySelectorAll('.pelatihan-checkbox');
            const pelatihanCounterBadge = document.getElementById('pelatihanCounterBadge');
            function updatePelatihanCounter() {
                if (!pelatihanCounterBadge) return;
                const checkedCount = Array.from(checkboxes).filter((cb) => cb.checked).length;
                pelatihanCounterBadge.textContent = checkedCount + ' / ' + checkboxes.length + ' Selesai';
            }
            checkboxes.forEach((cb) => cb.addEventListener('change', updatePelatihanCounter));

            const scoreInputs = document.querySelectorAll('.score-input');
            const liveAverageBadge = document.getElementById('liveAverageBadge');
            function updateScoreAverage() {
                if (!liveAverageBadge) return;
                const values = Array.from(scoreInputs)
                    .map((inp) => inp.value.trim())
                    .filter((val) => val !== '')
                    .map((val) => Number(val))
                    .filter((num) => !Number.isNaN(num) && num >= 0 && num <= 100);
                if (values.length === 0) {
                    liveAverageBadge.textContent = 'Rata-rata: -';
                } else {
                    const avg = Math.round(values.reduce((acc, n) => acc + n, 0) / values.length);
                    liveAverageBadge.textContent = 'Rata-rata: ' + avg;
                }
            }
            scoreInputs.forEach((inp) => inp.addEventListener('input', updateScoreAverage));

            [
                ['input_approval_rig_supt', 'print_rig_supt'],
                ['input_approval_wsr', 'print_wsr'],
                ['input_approval_phr', 'print_phr'],
            ].forEach(function ([inputId, targetId]) {
                const inputEl = document.getElementById(inputId);
                const targetEl = document.getElementById(targetId);
                if (inputEl && targetEl) {
                    inputEl.addEventListener('input', function () {
                        targetEl.textContent = inputEl.value.trim() || '........................';
                    });
                }
            });

            const selector = document.getElementById('menteeSelector');
            let previousMenteeId = selector ? selector.value : '';

            const form = document.getElementById('evaluasiForm');
            let isDirty = false;
            let isSubmitting = false;
            let pendingUrl = null;

            const modal = document.getElementById('unsavedModal');
            const btnStay = document.getElementById('btnStayPage');
            const btnLeave = document.getElementById('btnLeavePage');

            if (form) {
                form.addEventListener('input', function () { isDirty = true; });
                form.addEventListener('change', function () { isDirty = true; });

                form.addEventListener('submit', function () {
                    isSubmitting = true;
                    isDirty = false;
                });
            }

            if (selector) {
                selector.addEventListener('change', function () {
                    if (!this.value) return;
                    const targetUrl = this.dataset.baseUrl + '/' + this.value;

                    if (isDirty && !isSubmitting) {
                        pendingUrl = targetUrl;
                        modal.classList.remove('hidden');
                    } else {
                        window.location.href = targetUrl;
                    }
                });
            }

            document.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    const href = link.getAttribute('href');
                    if (!href || href.startsWith('#') || link.target === '_blank') return;

                    if (isDirty && !isSubmitting) {
                        e.preventDefault();
                        pendingUrl = link.href;
                        modal.classList.remove('hidden');
                    }
                });
            });

            if (btnStay) {
                btnStay.addEventListener('click', function () {
                    pendingUrl = null;
                    if (selector) {
                        selector.value = previousMenteeId;
                    }
                    modal.classList.add('hidden');
                });
            }

            if (btnLeave) {
                btnLeave.addEventListener('click', function () {
                    isDirty = false;
                    modal.classList.add('hidden');
                    if (pendingUrl) {
                        window.location.href = pendingUrl;
                    }
                });
            }

            window.addEventListener('beforeunload', function (e) {
                if (isDirty && !isSubmitting && !window.__allowUnload) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        });
    </script>

    @include('partials.logout-modal')

</body>
</html>
