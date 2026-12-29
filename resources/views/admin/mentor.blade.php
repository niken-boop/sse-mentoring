<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mentor - Admin HSE</title>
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
                    <h1 class="text-lg sm:text-xl font-extrabold text-midnight truncate">Data Mentor</h1>
                    <p class="text-xs text-slatebrand truncate">Kelola akun pembimbing lapangan yang menilai mentee SSE</p>
                </div>
            </div>
            <button type="button" onclick="openAddModal()" class="shrink-0 inline-flex items-center gap-2 bg-flare hover:bg-flare-soft text-white text-xs sm:text-sm font-bold px-4 sm:px-5 py-2.5 rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Mentor
            </button>
        </header>

        <main class="p-4 sm:p-6 space-y-6 max-w-7xl w-full mx-auto">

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

            <!-- Tabel Data Mentor -->
            <section class="glass-panel rounded-[28px] overflow-hidden">
                <div class="px-6 py-5 border-b border-chalk-soft/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-extrabold text-midnight">Daftar Pembimbing Lapangan</h3>
                        <p class="text-xs text-slatebrand">Total {{ $mentors->count() }} mentor aktif</p>
                    </div>
                    <input id="mentorSearchInput" type="search" placeholder="Cari nama, email, jabatan..."
                        class="bg-white/85 border border-chalk-soft rounded-xl px-3.5 py-2 text-xs text-midnight placeholder:text-slatebrand focus:outline-none focus:border-royal w-full sm:w-64">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white/60 text-midnight text-xs uppercase tracking-wider border-b border-chalk-soft/70">
                            <tr>
                                <th class="py-3.5 px-6">Nama Mentor</th>
                                <th class="py-3.5 px-4">Email Login</th>
                                <th class="py-3.5 px-4">Jabatan</th>
                                <th class="py-3.5 px-4 text-center">Jumlah Mentee</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-chalk-soft/70">
                            @forelse($mentors as $m)
                                <tr class="mentor-row hover:bg-white/65 transition"
                                    data-search="{{ strtolower(($m->name ?? '') . ' ' . ($m->email ?? '') . ' ' . ($m->jabatan ?? '')) }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <span class="w-9 h-9 rounded-2xl bg-midnight/10 text-midnight font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($m->name ?? 'M', 0, 1)) }}
                                            </span>
                                            <span class="font-bold text-midnight">{{ $m->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $m->email }}</td>
                                    <td class="py-4 px-4 text-slatebrand">{{ $m->jabatan ?? 'Mentor Lapangan' }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-royal/10 text-royal">
                                            {{ $m->total_mentee }} Mentee
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                                        <button type="button"
                                            data-mentor='@json($m, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)'
                                            onclick="openEditModal(JSON.parse(this.dataset.mentor))"
                                            class="px-2.5 py-1 rounded-lg bg-white/80 border border-chalk-soft text-xs font-bold text-midnight hover:border-royal transition">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('mentors.destroy', $m->id) }}" class="inline" onsubmit="return confirm('Hapus mentor ini? Mentee bimbingannya akan otomatis di-set Belum dipilih.')">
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
                                    <td colspan="5" class="py-10 px-6 text-center text-slatebrand text-sm">
                                        Belum ada data mentor. Klik tombol <strong>+ Tambah Mentor</strong> di kanan atas.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="mentorEmptySearchRow" class="hidden">
                                <td colspan="5" class="py-10 px-6 text-center text-slatebrand text-sm">
                                    Data mentor tidak ditemukan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Tambah Mentor -->
    @php
        $openAddOnErrors = $errors->any() && old('_modal') === 'add';
        $openEditOnErrors = $errors->any() && old('_modal') === 'edit';
    @endphp
    <div id="addModal" class="{{ $openAddOnErrors ? '' : 'hidden' }} fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="glass-modal rounded-3xl max-w-md w-full p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-midnight">Tambah Mentor Baru</h3>
                <button type="button" onclick="closeAddModal()" class="w-8 h-8 rounded-full bg-chalk-soft/60 text-slatebrand hover:text-midnight text-lg font-bold flex items-center justify-center">&times;</button>
            </div>
            @if($openAddOnErrors)
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-xl text-xs">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('mentors.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="add">
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('_modal') === 'add' ? old('name') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Email Login</label>
                    <input type="email" name="email" value="{{ old('_modal') === 'add' ? old('email') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('_modal') === 'add' ? old('jabatan') : '' }}" placeholder="Contoh: Driller / Tool Pusher" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Password <span class="font-normal text-slatebrand">(kosongkan = default: password)</span></label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 rounded-xl border border-chalk-soft bg-white/75 text-sm font-bold text-slatebrand hover:bg-chalk-soft">Batal</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-royal hover:bg-midnight text-white text-sm font-bold transition">Simpan Mentor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Mentor -->
    <div id="editModal" class="{{ $openEditOnErrors ? '' : 'hidden' }} fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="glass-modal rounded-3xl max-w-md w-full p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-midnight">Edit Data Mentor</h3>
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
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Nama Lengkap</label>
                    <input type="text" id="edit_name" name="name" value="{{ old('_modal') === 'edit' ? old('name') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Email Login</label>
                    <input type="email" id="edit_email" name="email" value="{{ old('_modal') === 'edit' ? old('email') : '' }}" required class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Jabatan</label>
                    <input type="text" id="edit_jabatan" name="jabatan" value="{{ old('_modal') === 'edit' ? old('jabatan') : '' }}" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-midnight mb-1">Password Baru <span class="font-normal text-slatebrand">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full bg-white/85 rounded-xl border border-chalk-soft px-3.5 py-2.5 text-sm focus:border-royal focus:outline-none">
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
        function openEditModal(m) {
            const actionUrl = '/mentors/' + m.id;
            document.getElementById('editForm').action = actionUrl;
            document.getElementById('edit_action_input').value = actionUrl;
            document.getElementById('edit_name').value = m.name ?? '';
            document.getElementById('edit_email').value = m.email ?? '';
            document.getElementById('edit_jabatan').value = m.jabatan ?? '';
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

            const searchInput = document.getElementById('mentorSearchInput');
            const rows = document.querySelectorAll('.mentor-row');
            const emptyRow = document.getElementById('mentorEmptySearchRow');

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const q = (this.value || '').trim().toLowerCase();
                    let visible = 0;
                    rows.forEach(function (row) {
                        const show = !q || (row.dataset.search || '').includes(q);
                        row.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });
                    if (emptyRow && rows.length > 0) {
                        emptyRow.classList.toggle('hidden', visible > 0);
                    }
                });
            }
        });
    </script>

    @include('partials.logout-modal')

</body>
</html>
