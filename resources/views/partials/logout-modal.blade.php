<!-- Modal Konfirmasi Logout -->
<div id="logoutModal" class="hidden fixed inset-0 z-50 bg-midnight/45 backdrop-blur-sm flex items-center justify-center p-4 no-print">
    <div class="glass-modal rounded-3xl max-w-md w-full p-6 sm:p-7 text-center space-y-4">
        <div class="w-12 h-12 rounded-full bg-flare/10 text-flare flex items-center justify-center mx-auto">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
        </div>
        <div>
            <h3 class="text-lg font-extrabold text-midnight">Konfirmasi Logout</h3>
            <p class="text-sm text-slatebrand mt-1">
                Apakah Anda yakin ingin keluar dari sistem sekarang?
            </p>
        </div>
        <div class="flex justify-center gap-3 pt-2">
            <button type="button" id="btnCancelLogout" class="px-5 py-2.5 rounded-xl border border-chalk-soft text-sm font-bold text-midnight hover:bg-chalk-soft transition">
                Batal
            </button>
            <button type="button" id="btnConfirmLogout" class="px-5 py-2.5 rounded-xl bg-flare hover:bg-flare-soft text-white text-sm font-bold transition">
                Ya, Logout
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const logoutModal = document.getElementById('logoutModal');
        const btnCancelLogout = document.getElementById('btnCancelLogout');
        const btnConfirmLogout = document.getElementById('btnConfirmLogout');
        if (!logoutModal) return;

        let pendingLogoutForm = null;

        document.querySelectorAll('form[action="{{ route('logout') }}"]').forEach(function (logoutForm) {
            logoutForm.addEventListener('submit', function (e) {
                if (logoutForm.dataset.confirmed === 'true') return;
                e.preventDefault();
                pendingLogoutForm = logoutForm;
                logoutModal.classList.remove('hidden');
            });
        });

        function closeLogoutModal() {
            pendingLogoutForm = null;
            logoutModal.classList.add('hidden');
        }

        if (btnCancelLogout) {
            btnCancelLogout.addEventListener('click', closeLogoutModal);
        }

        if (btnConfirmLogout) {
            btnConfirmLogout.addEventListener('click', function () {
                if (!pendingLogoutForm) return;
                window.__allowUnload = true;
                pendingLogoutForm.dataset.confirmed = 'true';
                HTMLFormElement.prototype.submit.call(pendingLogoutForm);
            });
        }

        logoutModal.addEventListener('click', function (e) {
            if (e.target === logoutModal) closeLogoutModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !logoutModal.classList.contains('hidden')) {
                closeLogoutModal();
            }
        });
    });
</script>
