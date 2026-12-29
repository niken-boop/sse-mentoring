<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mentee (SSE) - Admin HSE</title>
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-midnight truncate">Data Mentee (SSE)</h1>
                    <p class="text-xs text-slatebrand truncate">Kelola pekerja baru, penugasan mentor, dan status program</p>
                </div>
            </div>
            <button type="button" onclick="openAddModal()" class="shrink-0 inline-flex items-center gap-2 bg-flare hover:bg-flare-soft text-white text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Mentee
            </button>
        </header>

        <main class="p-4 sm:p-6 space-y-6 max-w-7xl w-full mx-auto">

            <!-- Alert Sukses / Error -->
            @if(session('success'))
                <div class="glass-panel border-emerald-200 bg-emerald-50/85 text-emerald-700 px-5 py-3.5 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="glass-panel border-red-200 bg-red-50/85 text-red-700 px-5 py-3.5 rounded-2xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tabel Data Mentee -->
            <section class="glass-panel rounded-[28px] overflow-hidden">
                <div class="px-6 py-5 border-b border-chalk-soft/80 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-extrabold text-midnight">Daftar Pekerja Baru (SSE)</h3>
                            <p class="text-xs text-slatebrand">Total {{ $mentees->count() }} mentee terdaftar</p>
                        </div>
                        <input id="menteeSearchInput" type="search" placeholder="Cari nama, email, jabatan, mentor..."
                            class="bg-white/85 border border-chalk-soft rounded-xl px-3.5 py-2 text-xs text-midnight placeholder:text-slatebrand focus:outline-none focus:border-royal w-full sm:w-64">
                    </div>

                    <div class="flex flex-wrap items-center gap-2" id="menteeStatusPills">
                        <button type="button" data-status="" class="status-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-midnight text-white transition">Semua</button>
                        <button type="button" data-status="aktif" class="status-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-midnight border border-chalk-soft hover:bg-white transition">Aktif</button>
                        <button type="button" data-status="release" class="status-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-royal border border-royal/20 hover:bg-royal/5 transition">Release</button>
                        <button type="button" data-status="early_release" class="status-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-emerald-700 border border-emerald-200 hover:bg-emerald-50 transition">Early Release</button>
                        <button type="button" data-status="perpanjang" class="status-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-white/75 text-flare border border-flare/25 hover:bg-flare/5 transition">Perpanjang</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white/60 text-midnight text-xs uppercase tracking-wider border-b border-chalk-soft/70">
                            <tr>
                                <th class="py-3.5 px-6">Nama SSE</th>
                                <th class="py-3.5 px-4">Jabatan</th>
                                <th class="py-3.5 px-4">Kontraktor</th>
                                <th class="py-3.5 px-4">No. Kru</th>
                                <th class="py-3.5 px-4">Mentor</th>
                                <th class="py-3.5 px-4">Mulai SSE</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-chalk-soft/70">
                            @forelse($mentees as $item)
                                <tr class="mentee-row hover:bg-white/65 transition"
                                    data-status="{{ $item->status_sse ?? 'aktif' }}"
                                    data-search="{{ strtolower(($item->mentee_name ?? '') . ' ' . ($item->mentee_email ?? '') . ' ' . ($item->jabatan_sse ?? '') . ' ' . ($item->no_kru ?? '') . ' ' . ($item->mentor_name ?? '')) }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <span class="w-9 h-9 rounded-2xl bg-royal/10 text-royal font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($item->mentee_name ?? 'S', 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="font-bold text-midnight">{{ $item->mentee_name ?? '-' }}</p>
                                                <p class="text-[11px] text-slatebrand">{{ $item->mentee_email ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-slatebrand font-medium">{{ $item->jabatan_sse }}</td>
                                    <td class="py-4 px-4 text-slatebrand text-xs">{{ $item->kontraktor }}</td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $item->no_kru ?? '-' }}</td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $item->mentor_name ?? 'Belum dipilih' }}</td>
                                    <td class="py-4 px-4 text-xs text-slatebrand">{{ $item->start_sse }}</td>
                                    <td class="py-4 px-4 text-center">
                                        @if($item->status_sse === 'early_release')
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Early Release</span>
                                        @elseif($item->status_sse === 'release')
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-royal/10 text-royal">Release</span>
                                        @elseif($item->status_sse === 'perpanjang')
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-flare/10 text-flare">Perpanjang</span>
                                        @else
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-chalk-soft text-midnight">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('evaluasi.sse', $item->id) }}" class="inline-block px-2.5 py-1 rounded-lg bg-royal/10 text-royal hover:bg-royal hover:text-white text-xs font-bold transition">
                                            F002
                                        </a>
                                        <button type="button"
                                            data-mentee='@json($item, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)'
                                            onclick="openEditModal(JSON.parse(this.dataset.mentee))"
                                            class="px-2.5 py-1 rounded-lg bg-white/80 border border-chalk-soft text-xs font-bold text-midnight hover:border-royal transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('mentees.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Hapus data mentee ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-flare/10 text-xs font-bold text-flare hover:bg-flare hover:text-white transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-10 px-6 text-center text-slatebrand text-sm">
                                        Belum ada data mentee. Klik tombol <strong>+ Tambah Mentee</strong> di kanan atas.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="menteeEmptySearchRow" class="hidden">
                                <td colspan="8" class="py-10 px-6 text-center text-slatebrand text-sm">
                                    Data mentee tidak ditemukan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Tambah Mentee -->
    @php
        $openAddOnErrors = $errors->any() && old('_modal') === 'add';
        $openEditOnErrors = $errors->any() && old('_modal') === 'edit';
    @endphp
    <div id="addModal" class="{{ $openAddOnErrors ? '' : 'hidden' }} fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="glass-modal rounded-3xl max-w-lg w-full p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-midnight">Tambah Mentee Baru</h3>
                <button type="button" onclick="closeAddModal()" class="w-8 h-8 rounded-full bg-chalk-soft/60 text-slatebrand hover:text-midnight text-lg font-bold flex items-center justify-center">&times;</button>
            </div>
            @if($openAddOnErrors)
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-xl text-xs">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('mentees.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="add">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('_modal') === 'add' ? old('name') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('_modal') === 'add' ? old('email') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Jabatan SSE</label>
                        <select name="jabatan_sse" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                            @foreach($jabatanList as $j)
                                <option value="{{ $j }}" {{ (old('_modal') === 'add' && old('jabatan_sse') === $j) ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">No. Kru</label>
                        <input type="text" name="no_kru" value="{{ old('_modal') === 'add' ? old('no_kru') : '' }}" placeholder="Contoh: Kru A" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Kontraktor</label>
                    <input type="text" name="kontraktor" value="{{ old('_modal') === 'add' ? old('kontraktor', 'PT. Patra Drilling Contractor') : 'PT. Patra Drilling Contractor' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Pilih Mentor</label>
                        <select name="mentor_id" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                            <option value="">-- Belum dipilih --</option>
                            @foreach($mentors as $m)
                                <option value="{{ $m->id }}" {{ (old('_modal') === 'add' && (string) old('mentor_id') === (string) $m->id) ? 'selected' : '' }}>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Tanggal Mulai SSE</label>
                        <input type="date" name="start_sse" value="{{ old('_modal') === 'add' ? old('start_sse') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 rounded-xl border border-chalk-soft bg-white/75 text-sm font-bold text-slatebrand hover:bg-chalk-soft">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-royal hover:bg-midnight text-white text-sm font-bold transition">Simpan Mentee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Mentee -->
    <div id="editModal" class="{{ $openEditOnErrors ? '' : 'hidden' }} fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="glass-modal rounded-3xl max-w-lg w-full p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-midnight">Edit Data Mentee</h3>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-full bg-chalk-soft/60 text-slatebrand hover:text-midnight text-lg font-bold flex items-center justify-center">&times;</button>
            </div>
            @if($openEditOnErrors)
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-xl text-xs">
                    {{ $errors->first() }}
                </div>
            @endif
            <form id="editForm" method="POST" action="{{ old('_modal') === 'edit' ? old('_edit_action', '') : '' }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" id="edit_action_input" name="_edit_action" value="{{ old('_modal') === 'edit' ? old('_edit_action') : '' }}">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Nama Lengkap</label>
                        <input type="text" id="edit_name" name="name" value="{{ old('_modal') === 'edit' ? old('name') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Email</label>
                        <input type="email" id="edit_email" name="email" value="{{ old('_modal') === 'edit' ? old('email') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Jabatan SSE</label>
                        <select id="edit_jabatan" name="jabatan_sse" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                            @foreach($jabatanList as $j)
                                <option value="{{ $j }}" {{ (old('_modal') === 'edit' && old('jabatan_sse') === $j) ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">No. Kru</label>
                        <input type="text" id="edit_no_kru" name="no_kru" value="{{ old('_modal') === 'edit' ? old('no_kru') : '' }}" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Kontraktor</label>
                    <input type="text" id="edit_kontraktor" name="kontraktor" value="{{ old('_modal') === 'edit' ? old('kontraktor') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Pilih Mentor</label>
                        <select id="edit_mentor" name="mentor_id" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                            <option value="">-- Belum dipilih --</option>
                            @foreach($mentors as $m)
                                <option value="{{ $m->id }}" {{ (old('_modal') === 'edit' && (string) old('mentor_id') === (string) $m->id) ? 'selected' : '' }}>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-midnight mb-1">Tanggal Mulai SSE</label>
                        <input type="date" id="edit_start_sse" name="start_sse" value="{{ old('_modal') === 'edit' ? old('start_sse') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Status SSE</label>
                    <select id="edit_status" name="status_sse" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                        <option value="aktif" {{ (old('_modal') === 'edit' && old('status_sse') === 'aktif') ? 'selected' : '' }}>Aktif</option>
                        <option value="release" {{ (old('_modal') === 'edit' && old('status_sse') === 'release') ? 'selected' : '' }}>Release</option>
                        <option value="early_release" {{ (old('_modal') === 'edit' && old('status_sse') === 'early_release') ? 'selected' : '' }}>Early Release</option>
                        <option value="perpanjang" {{ (old('_modal') === 'edit' && old('status_sse') === 'perpanjang') ? 'selected' : '' }}>Perpanjang</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded-xl border border-chalk-soft bg-white/75 text-sm font-bold text-slatebrand hover:bg-chalk-soft">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-royal hover:bg-midnight text-white text-sm font-bold transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }
        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }
        function openEditModal(item) {
            const actionUrl = '/mentees/' + item.id;
            document.getElementById('editForm').action = actionUrl;
            document.getElementById('edit_action_input').value = actionUrl;
            document.getElementById('edit_name').value = item.mentee_name ?? '';
            document.getElementById('edit_email').value = item.mentee_email ?? '';
            document.getElementById('edit_jabatan').value = item.jabatan_sse ?? 'Rigger';
            document.getElementById('edit_no_kru').value = item.no_kru ?? '';
            document.getElementById('edit_kontraktor').value = item.kontraktor ?? '';
            document.getElementById('edit_mentor').value = item.mentor_id ?? '';
            document.getElementById('edit_start_sse').value = (item.start_sse ?? '').slice(0, 10);
            document.getElementById('edit_status').value = item.status_sse ?? 'aktif';
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');

            if (addModal) {
                addModal.addEventListener('click', function (e) {
                    if (e.target === addModal) closeAddModal();
                });
            }
            if (editModal) {
                editModal.addEventListener('click', function (e) {
                    if (e.target === editModal) closeEditModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAddModal();
                    closeEditModal();
                }
            });

            const searchInput = document.getElementById('menteeSearchInput');
            const pills = document.querySelectorAll('#menteeStatusPills .status-pill');
            const rows = document.querySelectorAll('.mentee-row');
            const emptyRow = document.getElementById('menteeEmptySearchRow');
            let currentStatus = '';

            function applyFilter() {
                const q = (searchInput.value || '').trim().toLowerCase();
                let visible = 0;
                rows.forEach(function (row) {
                    const matchText = !q || (row.dataset.search || '').includes(q);
                    const matchStatus = !currentStatus || row.dataset.status === currentStatus;
                    const show = matchText && matchStatus;
                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                pills.forEach(function (pill) {
                    const active = pill.dataset.status === currentStatus;
                    pill.classList.toggle('ring-2', active);
                    pill.classList.toggle('ring-royal/40', active);
                });
                if (emptyRow && rows.length > 0) {
                    emptyRow.classList.toggle('hidden', visible > 0);
                }
            }

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    currentStatus = this.dataset.status;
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
