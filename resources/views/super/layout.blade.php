<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Super Admin — Business Gateway</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; border-radius: 9px;
            color: #6B7280; font-size: 0.875rem; font-weight: 500;
            text-decoration: none; transition: all 0.15s ease;
        }
        .sidebar-link:hover { background: #E5E7EB; color: #111827; }
        .sidebar-link.active { background: #2563EB; color: #fff; font-weight: 600; }
        .sidebar-link.active i { color: #fff; }
        .sidebar-icon { width: 16px; text-align: center; flex-shrink: 0; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 99px; }

        .page-header   { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        .page-title    { font-size: 1.375rem; font-weight: 700; color: #111827; }
        .page-subtitle { font-size: 0.875rem; color: #6B7280; margin-top: 2px; }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            padding: 10px 16px; text-align: left;
            font-size: 0.75rem; font-weight: 600; color: #6B7280;
            text-transform: uppercase; letter-spacing: 0.05em;
            background: #F9FAFB; border-bottom: 1px solid #E5E7EB;
        }
        .data-table tbody tr { border-bottom: 1px solid #F3F4F6; transition: background 0.1s; }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #F9FAFB; }
        .data-table tbody td { padding: 12px 16px; font-size: 0.875rem; color: #374151; vertical-align: middle; }

        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 0.875rem; font-weight: 500; cursor: pointer; transition: all 0.15s; border: none; text-decoration: none; }
        .btn-primary   { background: #2563EB; color: white; }
        .btn-primary:hover { background: #1D4ED8; color: white; }
        .btn-secondary { background: #F3F4F6; color: #374151; }
        .btn-secondary:hover { background: #E5E7EB; }
        .btn-danger    { background: #FEE2E2; color: #DC2626; }
        .btn-danger:hover { background: #FECACA; color: #B91C1C; }
        .btn-success   { background: #D1FAE5; color: #065F46; }
        .btn-success:hover { background: #A7F3D0; }
        .btn-dark      { background: #1E293B; color: white; }
        .btn-dark:hover { background: #0F172A; color: white; }
        .btn-sm  { padding: 5px 10px; font-size: 0.8125rem; }

        /* Badges — text only, no background */
        .badge { display: inline-flex; align-items: center; gap: 4px; font-size: 0.75rem; font-weight: 600; }
        .badge-green  { color: #059669; }
        .badge-red    { color: #DC2626; }
        .badge-blue   { color: #2563EB; }
        .badge-amber  { color: #D97706; }
        .badge-gray   { color: #6B7280; }

        .stat-card { background: white; border-radius: 14px; padding: 20px 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #F3F4F6; }
        .stat-value { font-size: 1.875rem; font-weight: 800; color: #111827; line-height: 1; margin: 4px 0; }
        .stat-label { font-size: 0.8125rem; font-weight: 500; color: #6B7280; }

        .form-group  { margin-bottom: 1rem; }
        .form-label  { display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 6px; }
        .form-input  { width: 100%; padding: 9px 12px; border: 1.5px solid #E5E7EB; border-radius: 8px; font-size: 0.875rem; color: #111827; background: white; transition: border-color 0.15s; outline: none; }
        .form-input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-error { font-size: 0.8125rem; color: #DC2626; margin-top: 4px; }
    </style>
</head>
<body class="bg-gray-100 antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ── --}}
    <aside class="w-60 flex-shrink-0 h-screen bg-gray-100 border-r border-gray-200 flex flex-col">

        {{-- Brand --}}
        <div class="flex items-center gap-2.5 px-5 py-5 border-b border-gray-200">
            <div class="w-8 h-8 flex-shrink-0">
                <img src="{{ asset('images/mkposicon.png') }}" alt="Business Gateway" class="w-full h-full object-contain">
            </div>
            <div>
                <div class="text-sm font-bold text-gray-900 leading-tight">Business Gateway</div>
                <div class="text-xs text-gray-400">Super Admin</div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">
            <a href="{{ route('super.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('super.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line sidebar-icon"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('super.tenants.index') }}"
               class="sidebar-link {{ request()->routeIs('super.tenants.*') ? 'active' : '' }}">
                <i class="fas fa-store sidebar-icon"></i>
                <span>Tenants / Shops</span>
            </a>
        </nav>

        {{-- User + logout --}}
        <div class="border-t border-gray-200 p-3 space-y-1">
            <div class="flex items-center gap-2.5 px-2 py-2">
                <div class="w-8 h-8 rounded-full bg-gray-800 text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400">Super Admin</p>
                </div>
            </div>
            <form method="POST" action="{{ route('super.logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2 text-xs text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors font-medium">
                    <i class="fas fa-sign-out-alt text-xs"></i>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main content ── --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">

        <header class="flex-shrink-0 bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
            <span class="text-sm text-gray-400">{{ now()->format('l, d M Y') }}</span>
            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-3 py-1 rounded-full">
                <i class="fas fa-shield-alt mr-1"></i> Super Admin Mode
            </span>
        </header>

        <main class="flex-1 overflow-y-auto">
            <div class="p-6">
                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Toast container --}}
<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none" style="min-width:280px"></div>

{{-- Confirm modal --}}
<div id="confirm-modal" class="fixed inset-0 bg-black/50 z-50 items-center justify-center p-4 backdrop-blur-sm" style="display:none">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <div class="flex gap-4 mb-5">
            <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-500"></i>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-900">Confirm Action</h3>
                <p id="confirm-message" class="text-sm text-gray-500 mt-1">Are you sure?</p>
            </div>
        </div>
        <div class="flex gap-3 justify-end">
            <button id="confirm-cancel" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Cancel</button>
            <button id="confirm-ok" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg transition-colors">Confirm</button>
        </div>
    </div>
</div>

<script>
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const cfg = {
        success: { bg: 'bg-emerald-500', icon: 'fa-check-circle' },
        error:   { bg: 'bg-red-500',     icon: 'fa-times-circle' },
        warning: { bg: 'bg-amber-500',   icon: 'fa-exclamation-circle' },
    };
    const c = cfg[type] || cfg.success;
    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl text-white shadow-lg text-sm font-medium max-w-xs transform translate-y-3 opacity-0 transition-all duration-300 ${c.bg}`;
    toast.innerHTML = `<i class="fas ${c.icon} flex-shrink-0"></i><span>${message}</span>`;
    container.appendChild(toast);
    requestAnimationFrame(() => requestAnimationFrame(() => toast.classList.remove('translate-y-3', 'opacity-0')));
    setTimeout(() => { toast.classList.add('translate-y-3', 'opacity-0'); setTimeout(() => toast.remove(), 300); }, 3500);
}

function showConfirm(message, onConfirm, label = 'Confirm') {
    const modal = document.getElementById('confirm-modal');
    document.getElementById('confirm-message').textContent = message;
    document.getElementById('confirm-ok').textContent = label;
    modal.style.display = 'flex';
    const ok = document.getElementById('confirm-ok');
    const cancel = document.getElementById('confirm-cancel');
    const cleanup = () => { modal.style.display = 'none'; ok.onclick = null; cancel.onclick = null; };
    ok.onclick = () => { cleanup(); onConfirm(); };
    cancel.onclick = () => cleanup();
    modal.addEventListener('click', e => { if (e.target === modal) cleanup(); });
}

document.addEventListener('DOMContentLoaded', () => {
    @if(session('success'))
    showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
    showToast(@json(session('error')), 'error');
    @endif

    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            showConfirm(form.dataset.confirm, () => form.submit(), form.dataset.label || 'Confirm');
        });
    });
});
</script>
@stack('scripts')
</body>
</html>
