<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BengkelPro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: #f1f5f9;
            font-family: 'Inter', sans-serif;
        }
        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 860px; min-height: 520px;
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 4px 32px rgba(0,0,0,0.10);
        }
        .left-panel {
            background: #1a56db; padding: 40px;
            display: flex; flex-direction: column; justify-content: space-between; color: #fff;
        }
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo-box { width: 36px; height: 36px; background: #fff; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .logo-box i { color: #1a56db; font-size: 20px; }
        .logo-text { font-size: 18px; font-weight: 600; }
        .left-body { flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 32px 0; }
        .left-title { font-size: 24px; font-weight: 700; line-height: 1.4; margin-bottom: 10px; }
        .left-sub { color: #93c5fd; font-size: 14px; line-height: 1.6; }
        .feat-list { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; }
        .feat-item { display: flex; align-items: center; gap: 10px; color: #bfdbfe; font-size: 13px; }
        .feat-dot { width: 22px; height: 22px; border-radius: 50%; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .left-footer { color: #93c5fd; font-size: 12px; }

        .right-panel { background: #fff; padding: 48px 40px; display: flex; flex-direction: column; justify-content: center; }
        .form-title { font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 4px; }
        .form-sub { font-size: 13px; color: #6b7280; margin-bottom: 28px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap i.left-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 16px; pointer-events: none; }
        .input-wrap input {
            width: 100%; padding: 10px 12px 10px 36px;
            border: 1px solid #d1d5db; border-radius: 8px;
            font-size: 14px; color: #111827; background: #fff; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-wrap input:focus { border-color: #1a56db; box-shadow: 0 0 0 3px #dbeafe; }
        .input-wrap input.is-error { border-color: #ef4444; box-shadow: 0 0 0 3px #fee2e2; }
        .eye-btn { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; padding: 0; }
        .row-extra { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .btn-login {
            width: 100%; padding: 11px; background: #1a56db; color: #fff;
            border: none; border-radius: 8px; font-size: 14px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background 0.2s, transform 0.1s;
            position: relative; overflow: hidden;
        }
        .btn-login:hover { background: #1d4ed8; }
        .btn-login:active { transform: scale(0.98); }
        .btn-login:disabled { cursor: not-allowed; opacity: 0.7; }

        /* Alert box */
        .alert-box {
            border-radius: 8px; padding: 10px 14px;
            font-size: 13px; margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
            animation: slideDown 0.3s ease;
        }
        .alert-error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
        .alert-success { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Overlay animasi */
        .anim-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 999;
            align-items: center; justify-content: center;
            flex-direction: column; gap: 16px;
        }
        .anim-overlay.show { display: flex; }
        .anim-circle {
            width: 90px; height: 90px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .anim-circle.success { background: #22c55e; }
        .anim-circle.error   { background: #ef4444; }
        .anim-circle i { color: #fff; font-size: 44px; }
        .anim-text { color: #fff; font-size: 16px; font-weight: 600; }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.3); }
            to   { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

{{-- Overlay Animasi --}}
<div class="anim-overlay" id="animOverlay">
    <div class="anim-circle" id="animCircle">
        <i class="ti" id="animIcon"></i>
    </div>
    <div class="anim-text" id="animText"></div>
</div>

<div class="login-wrapper">
    {{-- Panel Kiri --}}
    <div class="left-panel">
        <div class="logo">
            <div class="logo-box"><i class="ti ti-tools"></i></div>
            <span class="logo-text">BengkelPro</span>
        </div>
        <div class="left-body">
            <div class="left-title">Sistem Manajemen<br>Bengkel Modern</div>
            <div class="left-sub">Kelola work order, pelanggan, stok suku cadang, dan laporan dalam satu platform.</div>
            <div class="feat-list">
                <div class="feat-item"><div class="feat-dot"><i class="ti ti-check" style="font-size:12px"></i></div>Manajemen Work Order real-time</div>
                <div class="feat-item"><div class="feat-dot"><i class="ti ti-check" style="font-size:12px"></i></div>Notifikasi stok suku cadang</div>
                <div class="feat-item"><div class="feat-dot"><i class="ti ti-check" style="font-size:12px"></i></div>Laporan & export PDF</div>
                <div class="feat-item"><div class="feat-dot"><i class="ti ti-check" style="font-size:12px"></i></div>Multi-mekanik & role akses</div>
            </div>
        </div>
        <div class="left-footer">© {{ date('Y') }} BengkelPro · v1.0.0</div>
    </div>

    {{-- Panel Kanan --}}
    <div class="right-panel">
        <div class="form-title">Selamat datang</div>
        <div class="form-sub">Masuk untuk mengakses dashboard bengkel Anda</div>

        {{-- Error dari Laravel --}}
        @if ($errors->any())
        <div class="alert-box alert-error" id="serverError">
            <i class="ti ti-alert-circle" style="font-size:18px;flex-shrink:0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        @if (session('status'))
        <div class="alert-box alert-success">
            <i class="ti ti-circle-check" style="font-size:18px;flex-shrink:0"></i>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="ti ti-mail left-icon"></i>
                    <input type="email" name="email" id="email"
                           value="{{ old('email') }}"
                           placeholder="admin@bengkel.com"
                           class="{{ $errors->any() ? 'is-error' : '' }}"
                           required autofocus>
                </div>
                <div id="emailErr" style="font-size:12px;color:#ef4444;margin-top:4px;display:none">
                    <i class="ti ti-alert-circle"></i> Email tidak valid
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="ti ti-lock left-icon"></i>
                    <input type="password" name="password" id="password"
                           placeholder="••••••••"
                           class="{{ $errors->any() ? 'is-error' : '' }}"
                           required>
                    <button type="button" class="eye-btn" onclick="togglePass()">
                        <i class="ti ti-eye" id="eyeIcon"></i>
                    </button>
                </div>
                <div id="passErr" style="font-size:12px;color:#ef4444;margin-top:4px;display:none">
                    <i class="ti ti-alert-circle"></i> Password wajib diisi
                </div>
            </div>

            <div class="row-extra">
                <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#6b7280;cursor:pointer">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat saya
                </label>
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:13px;color:#1a56db;text-decoration:none">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login" id="btnLogin">
                <i class="ti ti-login"></i>
                <span id="btnText">Masuk ke Dashboard</span>
            </button>
        </form>
    </div>
</div>

{{-- Tampilkan animasi gagal kalau ada error dari server --}}
@if ($errors->any())
<script>
    window.addEventListener('load', function () {
        showAnim('error', 'Login gagal!');
    });
</script>
@endif

<script>
function togglePass() {
    var inp = document.getElementById('password');
    var ico = document.getElementById('eyeIcon');
    inp.type = inp.type === 'password' ? 'text' : 'password';
    ico.className = inp.type === 'password' ? 'ti ti-eye' : 'ti ti-eye-off';
}

function showAnim(type, text) {
    var overlay = document.getElementById('animOverlay');
    var circle  = document.getElementById('animCircle');
    var icon    = document.getElementById('animIcon');
    var label   = document.getElementById('animText');

    circle.className = 'anim-circle ' + type;
    icon.className   = type === 'success' ? 'ti ti-check' : 'ti ti-x';
    label.textContent = text;
    overlay.classList.add('show');

    if (type === 'error') {
        setTimeout(function () {
            overlay.classList.remove('show');
        }, 1800);
    }
}

document.getElementById('loginForm').addEventListener('submit', function (e) {
    var email   = document.getElementById('email');
    var pass    = document.getElementById('password');
    var emailErr = document.getElementById('emailErr');
    var passErr  = document.getElementById('passErr');
    var valid = true;

    emailErr.style.display = 'none';
    passErr.style.display  = 'none';
    email.classList.remove('is-error');
    pass.classList.remove('is-error');

    if (!email.value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        emailErr.style.display = 'block';
        email.classList.add('is-error');
        valid = false;
    }
    if (!pass.value) {
        passErr.style.display = 'block';
        pass.classList.add('is-error');
        valid = false;
    }

    if (!valid) {
        e.preventDefault();
        showAnim('error', 'Periksa kembali form Anda!');
        return;
    }

    // Tampilkan loading di tombol
    document.getElementById('btnText').textContent = 'Memproses...';
    document.getElementById('btnLogin').disabled = true;
});
</script>
</body>
</html>