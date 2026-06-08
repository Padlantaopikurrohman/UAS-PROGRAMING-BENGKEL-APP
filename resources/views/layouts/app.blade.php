<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BengkelPro — @yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; margin: 0; }
        .navbar {
            height: 56px; background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex; align-items: center;
            padding: 0 24px; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-icon { width: 32px; height: 32px; background: #1a56db; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .brand-icon i { color: #fff; font-size: 17px; }
        .brand-text { font-size: 17px; font-weight: 700; color: #111827; }
        .navbar-right { display: flex; align-items: center; gap: 16px; }
        .notif-btn { background: none; border: none; cursor: pointer; color: #6b7280; font-size: 20px; position: relative; padding: 4px; }
        .notif-badge { position: absolute; top: 0; right: 0; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; }
        .user-dropdown { position: relative; }
        .user-btn { display: flex; align-items: center; gap: 8px; background: none; border: none; cursor: pointer; padding: 4px 8px; border-radius: 8px; transition: background 0.2s; }
        .user-btn:hover { background: #f3f4f6; }
        .user-avatar { width: 32px; height: 32px; background: #1a56db; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 12px; font-weight: 600; }
        .user-name { font-size: 13px; font-weight: 500; color: #111827; }
        .dropdown-menu-custom {
            display: none; position: absolute; right: 0; top: calc(100% + 8px);
            background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08); min-width: 160px; z-index: 200;
            overflow: hidden;
        }
        .dropdown-menu-custom.show { display: block; }
        .dropdown-item-custom { display: flex; align-items: center; gap: 8px; padding: 10px 14px; font-size: 13px; color: #374151; text-decoration: none; cursor: pointer; background: none; border: none; width: 100%; transition: background 0.15s; }
        .dropdown-item-custom:hover { background: #f9fafb; }
        .dropdown-item-custom.danger { color: #ef4444; }

        .layout { display: flex; min-height: calc(100vh - 56px); }
        .sidebar { width: 220px; background: #fff; border-right: 1px solid #e5e7eb; padding: 16px 0; flex-shrink: 0; }
        .sidebar-section { padding: 0 12px; margin-bottom: 8px; }
        .sidebar-label { font-size: 10px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 8px; margin-bottom: 4px; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 8px; font-size: 13px; color: #6b7280; text-decoration: none; transition: all 0.15s; margin-bottom: 2px; }
        .sidebar-link:hover { background: #eff6ff; color: #1a56db; }
        .sidebar-link.active { background: #eff6ff; color: #1a56db; font-weight: 500; }
        .sidebar-link i { font-size: 18px; }

        .main-content { flex: 1; padding: 24px; overflow-x: hidden; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .page-title { font-size: 20px; font-weight: 700; color: #111827; margin: 0; }
        .page-sub { font-size: 13px; color: #6b7280; margin-top: 2px; }

        .card { background: #fff; border-radius: 12px; border: 1px solid #e5e7eb; padding: 20px; }
        .stat-card { background: #fff; border-radius: 12px; border: 1px solid #e5e7eb; padding: 18px 20px; }
        .stat-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .stat-val { font-size: 26px; font-weight: 700; color: #111827; }
        .stat-info { font-size: 12px; margin-top: 4px; display: flex; align-items: center; gap: 4px; }

        .badge-menunggu { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-proses   { background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-selesai  { background: #d1fae5; color: #065f46; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }

        .btn-primary-custom { background: #1a56db; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.2s; }
        .btn-primary-custom:hover { background: #1d4ed8; color: #fff; }

        .alert-success-custom { background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 10px 16px; font-size: 13px; color: #166534; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
    </style>
    @yield('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
        <div class="brand-icon"><i class="ti ti-tools"></i></div>
        <span class="brand-text">BengkelPro</span>
    </a>
    <div class="navbar-right">
        <button class="notif-btn">
            <i class="ti ti-bell"></i>
            <span class="notif-badge"></span>
        </button>
        <div class="user-dropdown">
            <button class="user-btn" onclick="toggleDropdown()">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <span class="user-name">{{ auth()->user()->name }}</span>
                <i class="ti ti-chevron-down" style="font-size:14px;color:#6b7280"></i>
            </button>
            <div class="dropdown-menu-custom" id="userDropdown">
                <a href="{{ route('profile.edit') }}" class="dropdown-item-custom">
                    <i class="ti ti-user" style="font-size:16px"></i> Profil Saya
                </a>
                <div style="height:1px;background:#f3f4f6;margin:4px 0"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item-custom danger">
                        <i class="ti ti-logout" style="font-size:16px"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="layout">
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-section">
            <div class="sidebar-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard"></i> Dashboard
            </a>
            <a href="{{ route('work-orders.index') }}" class="sidebar-link {{ request()->routeIs('work-orders.*') ? 'active' : '' }}">
                <i class="ti ti-clipboard-list"></i> Work Order
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="ti ti-users"></i> Pelanggan
            </a>
            <a href="{{ route('vehicles.index') }}" class="sidebar-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
                <i class="ti ti-car"></i> Kendaraan
            </a>
        </div>
        <div class="sidebar-section">
            <div class="sidebar-label">Operasional</div>
            <a href="{{ route('mechanics.index') }}" class="sidebar-link {{ request()->routeIs('mechanics.*') ? 'active' : '' }}">
                <i class="ti ti-tools"></i> Mekanik
            </a>
            <a href="{{ route('spare-parts.index') }}" class="sidebar-link {{ request()->routeIs('spare-parts.*') ? 'active' : '' }}">
                <i class="ti ti-package"></i> Spare Part
            </a>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <main class="main-content">
        @if(session('success'))
        <div class="alert-success-custom">
            <i class="ti ti-circle-check" style="font-size:18px"></i>
            {{ session('success') }}
        </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/js/tabler.min.js"></script>
<script>
function toggleDropdown() {
    document.getElementById('userDropdown').classList.toggle('show');
}
document.addEventListener('click', function(e) {
    var dd = document.getElementById('userDropdown');
    if (!e.target.closest('.user-dropdown')) dd.classList.remove('show');
});
</script>
@yield('scripts')
</body>
</html>