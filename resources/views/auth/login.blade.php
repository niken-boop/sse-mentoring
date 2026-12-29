<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SSE Mentoring System</title>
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
<body class="glass-canvas text-midnight antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-4xl glass-panel rounded-[32px] overflow-hidden grid md:grid-cols-12 shadow-2xl">

        <!-- Sisi Kiri (Branding) -->
        <div class="md:col-span-5 bg-gradient-to-br from-midnight via-midnight-soft to-royal text-white p-7 sm:p-8 flex flex-col justify-center relative overflow-hidden">
            <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-flare/25 rounded-full blur-2xl"></div>

            <div class="relative z-10">
                <div class="inline-block bg-white rounded-2xl px-3 py-2 mb-6 shadow-sm">
                    <img src="{{ asset('images/logo pertamina.png') }}" alt="Pertamina Drilling" class="h-8 w-auto object-contain">
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/12 border border-white/15 text-[11px] font-bold mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-flare"></span>
                    TKO B08-012 • Form F002
                </span>
                <h1 class="text-2xl font-extrabold leading-snug">
                    Selamat Datang di <br>
                    <span class="text-slatebrand-light">SSE Mentoring System</span>
                </h1>
                <p class="text-sm text-chalk-soft/90 mt-3 leading-relaxed">
                    Masuk sebagai Admin HSE atau Mentor Lapangan untuk memantau progres dan verifikasi pekerja baru.
                </p>
            </div>
        </div>

        <!-- Sisi Kanan (Form Login) -->
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center bg-white/60 backdrop-blur-xl">
            <div class="mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/80 border border-chalk-soft text-xs font-bold text-slatebrand hover:text-royal transition">
                    ← Kembali ke Home
                </a>
                <h2 class="text-2xl font-extrabold text-midnight mt-4">Login Akun</h2>
                <p class="text-sm text-slatebrand mt-1">Masukkan email dan password Anda.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 bg-flare/10 border border-flare/30 text-flare text-sm font-medium px-4 py-3 rounded-2xl backdrop-blur-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-midnight mb-1.5">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="contoh: admin@sse.test"
                        class="w-full bg-white/85 border border-chalk-soft rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-royal/25 focus:border-royal transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-midnight mb-1.5">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full bg-white/85 border border-chalk-soft rounded-2xl pl-4 pr-11 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-royal/25 focus:border-royal transition"
                        >
                        <button
                            type="button"
                            id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slatebrand hover:text-midnight transition"
                        >
                            <svg id="eyeIconOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eyeIconClosed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-slatebrand font-semibold">
                        <input type="checkbox" name="remember" class="accent-royal rounded">
                        Ingat saya
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-royal hover:bg-midnight text-white font-bold py-3.5 rounded-2xl shadow-md transition"
                >
                    Masuk
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', isHidden);
                    eyeClosed.classList.toggle('hidden', !isHidden);
                });
            }
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

</body>
</html>
