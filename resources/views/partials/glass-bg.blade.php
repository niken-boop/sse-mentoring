<style>
    .glass-canvas {
        background-color: #EDF2F8;
        background-image:
            radial-gradient(at 8% 10%, rgba(0, 19, 158, 0.14) 0px, transparent 46%),
            radial-gradient(at 92% 14%, rgba(162, 181, 203, 0.38) 0px, transparent 44%),
            radial-gradient(at 82% 88%, rgba(255, 20, 20, 0.08) 0px, transparent 42%),
            radial-gradient(at 14% 88%, rgba(29, 47, 181, 0.10) 0px, transparent 46%);
        background-attachment: fixed;
    }
    .glass-panel {
        background: rgba(255, 255, 255, 0.74);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.88);
        box-shadow: 0 12px 32px -12px rgba(0, 11, 88, 0.10), inset 0 1px 0 rgba(255, 255, 255, 0.95);
    }
    .glass-soft {
        background: rgba(255, 255, 255, 0.56);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.78);
    }
    .glass-header {
        background: rgba(255, 255, 255, 0.74);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.86);
        box-shadow: 0 8px 24px -10px rgba(0, 11, 88, 0.08);
    }
    .glass-sidebar {
        background: linear-gradient(170deg, rgba(0, 11, 88, 0.94) 0%, rgba(26, 34, 88, 0.92) 55%, rgba(0, 19, 158, 0.90) 100%);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 20px 45px -15px rgba(0, 11, 88, 0.35);
    }
    .glass-modal {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(26px);
        -webkit-backdrop-filter: blur(26px);
        border: 1px solid rgba(255, 255, 255, 0.96);
        box-shadow: 0 24px 60px -14px rgba(0, 11, 88, 0.25);
    }
    .hover-card {
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
    }
    .hover-card:hover {
        transform: translateY(-3px);
        background: rgba(255, 255, 255, 0.90);
        border-color: rgba(0, 19, 158, 0.22);
        box-shadow: 0 18px 34px -14px rgba(0, 11, 88, 0.15);
    }
</style>

<!-- Ambient Glass Shapes -->
<div class="no-print pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-28 -left-24 w-[28rem] h-[28rem] rounded-full bg-royal/12 blur-3xl"></div>
    <div class="absolute top-1/4 -right-24 w-96 h-96 rounded-full bg-slatebrand-light/35 blur-3xl"></div>
    <div class="absolute -bottom-28 left-1/3 w-[26rem] h-[26rem] rounded-full bg-flare/6 blur-3xl"></div>
</div>
