@php
    $sidebarUser = auth()->user();
    $isMentorSidebar = $sidebarUser && $sidebarUser->isMentor();
@endphp

<!-- Desktop Floating Glass Sidebar -->
<aside class="hidden lg:flex lg:flex-col w-64 glass-sidebar text-white shrink-0 h-[calc(100vh-1.5rem)] sticky top-3 my-3 ml-3 rounded-[28px] overflow-y-auto no-print">
    <div class="px-5 pt-6 pb-5 flex items-center gap-3 border-b border-white/10 shrink-0">
        <div class="bg-white rounded-2xl px-2.5 py-1.5 shadow-sm">
            <img src="{{ asset('images/logo pertamina.png') }}" alt="Pertamina Drilling" class="h-7 w-auto object-contain">
        </div>
        <div class="leading-tight">
            <p class="text-sm font-extrabold tracking-wide">SSE SYSTEM</p>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slatebrand-light">
                <span class="w-1.5 h-1.5 rounded-full bg-flare"></span>
                {{ $isMentorSidebar ? 'Mentor Lapangan' : 'Admin HSE' }}
            </span>
        </div>
    </div>

    <nav class="flex-1 px-3.5 py-5 space-y-1.5 text-sm font-semibold">
        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-slatebrand-light/90 mb-2">
            {{ $isMentorSidebar ? 'Menu Mentor' : 'Menu Utama' }}
        </p>

        @if($isMentorSidebar)
            <a href="{{ route('mentor.dashboard') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('mentor.dashboard') ? 'bg-white text-midnight shadow-md' : 'text-chalk-soft/85 hover:bg-white/12 hover:text-white' }}">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ request()->routeIs('mentor.dashboard') ? 'bg-royal/10 text-royal' : 'bg-white/10 text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
                Dashboard Mentor
            </a>
        @else
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'bg-white text-midnight shadow-md' : 'text-chalk-soft/85 hover:bg-white/12 hover:text-white' }}">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ request()->routeIs('dashboard') ? 'bg-royal/10 text-royal' : 'bg-white/10 text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
                Dashboard
            </a>

            <a href="{{ route('mentees.index') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('mentees.*') ? 'bg-white text-midnight shadow-md' : 'text-chalk-soft/85 hover:bg-white/12 hover:text-white' }}">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ request()->routeIs('mentees.*') ? 'bg-royal/10 text-royal' : 'bg-white/10 text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                Data Mentee (SSE)
            </a>

            <a href="{{ route('mentors.index') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('mentors.*') ? 'bg-white text-midnight shadow-md' : 'text-chalk-soft/85 hover:bg-white/12 hover:text-white' }}">
                <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ request()->routeIs('mentors.*') ? 'bg-royal/10 text-royal' : 'bg-white/10 text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </span>
                Data Mentor
            </a>
        @endif

        <a href="{{ route('evaluasi.sse') }}"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl transition {{ request()->routeIs('evaluasi.*') ? 'bg-white text-midnight shadow-md' : 'text-chalk-soft/85 hover:bg-white/12 hover:text-white' }}">
            <span class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ request()->routeIs('evaluasi.*') ? 'bg-royal/10 text-royal' : 'bg-white/10 text-white' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </span>
            Formulir F002
        </a>

        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-chalk-soft/85 hover:bg-white/12 hover:text-white transition">
            <span class="w-8 h-8 rounded-xl bg-white/10 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </span>
            Halaman Home
        </a>
    </nav>

    <div class="p-4 m-3 rounded-2xl bg-white/10 border border-white/10 space-y-3 shrink-0">
        @if($sidebarUser)
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-flare text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-sm">
                    {{ strtoupper(substr($sidebarUser->name ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate text-white">{{ $sidebarUser->name }}</p>
                    <p class="text-[11px] text-slatebrand-light truncate">{{ $sidebarUser->email }}</p>
                </div>
            </div>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-white/15 hover:bg-flare text-white text-xs font-bold py-2.5 rounded-xl border border-white/10 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Drawer Navigation -->
<div id="mobileSidebarOverlay" class="hidden fixed inset-0 z-50 lg:hidden no-print">
    <div id="mobileSidebarBackdrop" class="fixed inset-0 bg-midnight/45 backdrop-blur-sm"></div>
    <aside class="relative w-72 max-w-[85vw] h-full glass-sidebar text-white flex flex-col overflow-y-auto shadow-2xl rounded-r-[28px]">
        <div class="h-20 px-6 flex items-center justify-between border-b border-white/10 shrink-0">
            <div class="flex items-center gap-3">
                <div class="bg-white rounded-xl px-2 py-1">
                    <img src="{{ asset('images/logo pertamina.png') }}" alt="Pertamina Drilling" class="h-6 w-auto object-contain">
                </div>
                <div class="leading-tight">
                    <p class="text-sm font-extrabold">SSE SYSTEM</p>
                    <p class="text-[11px] text-slatebrand-light">{{ $isMentorSidebar ? 'Mentor Lapangan' : 'Admin HSE' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeMobileSidebar()" class="p-1.5 rounded-xl text-white/75 hover:text-white hover:bg-white/10" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm font-semibold">
            @if($isMentorSidebar)
                <a href="{{ route('mentor.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('mentor.dashboard') ? 'bg-white text-midnight' : 'text-chalk-soft/85 hover:bg-white/10' }}">Dashboard Mentor</a>
            @else
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-white text-midnight' : 'text-chalk-soft/85 hover:bg-white/10' }}">Dashboard</a>
                <a href="{{ route('mentees.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('mentees.*') ? 'bg-white text-midnight' : 'text-chalk-soft/85 hover:bg-white/10' }}">Data Mentee (SSE)</a>
                <a href="{{ route('mentors.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('mentors.*') ? 'bg-white text-midnight' : 'text-chalk-soft/85 hover:bg-white/10' }}">Data Mentor</a>
            @endif
            <a href="{{ route('evaluasi.sse') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl {{ request()->routeIs('evaluasi.*') ? 'bg-white text-midnight' : 'text-chalk-soft/85 hover:bg-white/10' }}">Formulir F002</a>
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-chalk-soft/85 hover:bg-white/10">Halaman Home</a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-white/10 hover:bg-flare text-white text-xs font-bold py-2.5 rounded-xl transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>
</div>

<script>
    function openMobileSidebar() {
        const el = document.getElementById('mobileSidebarOverlay');
        if (el) el.classList.remove('hidden');
    }
    function closeMobileSidebar() {
        const el = document.getElementById('mobileSidebarOverlay');
        if (el) el.classList.add('hidden');
    }
    document.addEventListener('DOMContentLoaded', function () {
        const backdrop = document.getElementById('mobileSidebarBackdrop');
        if (backdrop) {
            backdrop.addEventListener('click', closeMobileSidebar);
        }
    });
</script>
