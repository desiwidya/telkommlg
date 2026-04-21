<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QC Monitoring') - Telkom</title>
    <style>
        :root {
            --bg: #f1f5ff;
            --surface: #ffffff;
            --text: #111827;
            --muted: #64748b;
            --primary: #3b5bdb;
            --primary-hover: #2f49b5;
            --success: #0f9d7a;
            --success-hover: #0b7f62;
            --danger: #e03154;
            --danger-hover: #c22545;
            --border: #dbe7ff;
            --shadow: 0 12px 28px rgba(37, 99, 235, 0.12);
            --radius: 14px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            color: var(--text);
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.18), transparent 42%),
                radial-gradient(circle at bottom left, rgba(99, 102, 241, 0.14), transparent 36%),
                var(--bg);
            min-height: 100vh;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            background: linear-gradient(120deg, #93c5fd 0%, #3b82f6 55%, #1e3a8a 100%);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.28);
        }

        .navbar-main {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .navbar h1 {
            font-size: 1.15rem;
            letter-spacing: 0.2px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar-brand img {
            height: 40px;
            width: auto;
            display: block;
        }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1rem;
        }

        .navbar-nav a {
            color: #e2e8f0;
            text-decoration: none;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            font-size: 0.88rem;
        }

        .navbar-nav a:hover,
        .navbar-nav a.active {
            background: rgba(255, 255, 255, 0.26);
            color: #fff;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .navbar-actions span {
            font-weight: 600;
            font-size: 0.9rem;
            color: #dbeafe;
        }

        .container {
            max-width: 1240px;
            margin: 1.5rem auto 2.5rem;
            padding: 0 1rem;
        }

        .card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: clamp(1rem, 2.6vw, 2rem);
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.55rem 1.1rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: var(--danger-hover);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: var(--success-hover);
        }

        .alert {
            padding: 0.9rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #ecfdf3;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-danger {
            background: #fff1f2;
            color: #881337;
            border: 1px solid #fecdd3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        table th, table td {
            padding: 0.75rem 0.7rem;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        table th {
            background: #eef4ff;
            font-weight: 700;
            color: #1e3a8a;
        }

        table tr:hover {
            background: #f3f7ff;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 600;
            color: #1f2937;
            font-size: 0.9rem;
        }

        input, textarea, select {
            width: 100%;
            padding: 0.65rem 0.75rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.92rem;
            background: #fff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.18);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 0.9rem;
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 0.9rem 1rem;
            }

            .navbar-main {
                width: 100%;
                justify-content: space-between;
            }

            .navbar-nav {
                margin-left: 0;
                width: 100%;
            }

            .navbar-actions {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 768px) {
            .container {
                margin-top: 1rem;
                padding: 0 0.7rem;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .btn {
                width: auto;
                min-width: 96px;
            }
        }

        /* Modal Notifikasi */
        .notification-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }

        .notification-modal-content {
            background: white;
            padding: 1.75rem;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
            max-width: 500px;
            width: 90%;
            text-align: center;
        }

        .notification-message {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.5;
        }

        .notification-message.success {
            color: #065f46;
        }

        .notification-message.error {
            color: #7f1d1d;
        }

        .notification-message.warning {
            color: #92400e;
        }

        .notification-message.info {
            color: #1e40af;
        }
    </style>
    @yield('styles')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-main">
            <div class="navbar-brand">
                <img src="{{ asset('images/logo-telkom.png') }}" alt="Logo Telkom Akses">
                <h1>QC Monitoring Telkom</h1>
            </div>
            <div class="navbar-nav">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('data_qc.index') }}" class="{{ request()->routeIs('data_qc.*') ? 'active' : '' }}">Data QC</a>
            </div>
        </div>

        <div class="navbar-actions">
            @auth
                <span>{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    {{-- Modal Notifikasi --}}
    <div id="notificationModal" class="notification-modal" style="display: none;">
        <div class="notification-modal-content">
            <div id="notificationMessage" class="notification-message"></div>
            <button class="btn btn-primary" onclick="closeNotification()">OK</button>
        </div>
    </div>

    <script>
        // Fungsi untuk menampilkan notifikasi
        function showNotification(message, type = 'success') {
            const modal = document.getElementById('notificationModal');
            const messageEl = document.getElementById('notificationMessage');

            messageEl.textContent = message;
            messageEl.className = 'notification-message ' + type;

            modal.style.display = 'flex';

            // Auto close setelah 5 detik jika tidak diklik
            setTimeout(() => {
                if (modal.style.display !== 'none') {
                    closeNotification();
                }
            }, 5000);
        }

        // Fungsi untuk menutup notifikasi
        function closeNotification() {
            const modal = document.getElementById('notificationModal');
            modal.style.display = 'none';
        }

        // Tutup modal ketika klik di luar area modal
        document.getElementById('notificationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeNotification();
            }
        });

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeNotification();
            }
        });

        // Tampilkan notifikasi error jika ada
        @if ($errors->any())
            let errorMessage = '';
            @foreach ($errors->all() as $error)
                errorMessage += '{{ $error }}\n';
            @endforeach
            showNotification(errorMessage.trim(), 'error');
        @endif

        // Tampilkan notifikasi success jika ada
        @if (session('success'))
            showNotification('{{ session('success') }}', 'success');
        @endif

        // Tampilkan notifikasi error dari session
        @if (session('error'))
            showNotification('{{ session('error') }}', 'error');
        @endif

        // Tampilkan notifikasi warning dari session
        @if (session('warning'))
            showNotification('{{ session('warning') }}', 'warning');
        @endif

        // Tampilkan notifikasi info dari session
        @if (session('info'))
            showNotification('{{ session('info') }}', 'info');
        @endif
    </script>
</body>
</html>
