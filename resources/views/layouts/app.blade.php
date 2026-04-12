<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BRILink Dashboard</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
</head>
<body>
@php
    $notifications = [
        ['agent' => 'Agen Harudin (A-128)', 'product' => 'Usaha Toko Pulsa', 'date' => '3 Januari 2021'],
        ['agent' => 'Agen Mawar Janu (A-129)', 'product' => 'Alat MID', 'date' => '3 Januari 2021'],
        ['agent' => 'Agen Ersa Nur (A-128)', 'product' => 'Usaha Toko Kelontong', 'date' => '2 Januari 2021'],
        ['agent' => 'Agen Harian (A-130)', 'product' => 'Usaha Toko Pulsa', 'date' => '2 Januari 2021'],
        ['agent' => 'Agen Yuyun (A-129)', 'product' => 'Usaha Toko Pulsa', 'date' => '1 Januari 2021'],
    ];
@endphp

<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-logo">BAM</div>
            <div>
                <div class="sidebar-brand-title">BRILink</div>
                <div class="sidebar-brand-subtitle">Agent Management</div>
            </div>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-nav-item"><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}"><span class="nav-icon">🏠</span> Dashboard</a></li>
            <li class="sidebar-nav-item"><a href="{{ url('/hapus-agen') }}" class="{{ request()->is('hapus-agen') ? 'active' : '' }}"><span class="nav-icon">👥</span> Hapus Agen</a></li>
            <li class="sidebar-nav-item"><a href="{{ url('/onboarding') }}" class="{{ request()->is('onboarding') ? 'active' : '' }}"><span class="nav-icon">✨</span> Onboarding</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div>
                <p class="topbar-subtitle">Selamat Datang</p>
                <h1 class="topbar-title">Dashboard</h1>
            </div>

            <div class="topbar-right">
                <button type="button" class="topbar-action" id="notification-toggle" aria-label="Buka notifikasi" aria-expanded="false">🔔</button>
                <div class="topbar-user">
                    <div class="user-avatar">AM</div>
                    <div class="user-info">
                        <div class="user-name">Aina Maulina Esa</div>
                        <div class="user-role">Admin</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-shell">
            @yield('content')
        </div>
    </div>
</div>

<div class="notification-panel" id="notification-panel">
    <div class="notification-panel-header">
        <div class="notification-panel-title">Notifikasi</div>
        <button type="button" class="notification-read-button">Tandai Sudah Dibaca</button>
    </div>
    <div class="notification-panel-body">
        @foreach ($notifications as $notification)
            <div class="notification-item">
                <span class="notification-dot"></span>
                <div>
                    <div class="notification-message">
                        <strong>{{ $notification['agent'] }}</strong> baru saja mengajukan <strong>{{ $notification['product'] }}</strong>
                    </div>
                    <div class="notification-date">{{ $notification['date'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(function () {
        const notificationToggle = $('#notification-toggle');
        const notificationPanel = $('#notification-panel');

        notificationToggle.on('click', function (event) {
            event.stopPropagation();
            const willOpen = !notificationPanel.hasClass('is-open');
            notificationPanel.toggleClass('is-open', willOpen);
            notificationToggle.attr('aria-expanded', willOpen ? 'true' : 'false');
        });

        notificationPanel.on('click', function (event) {
            event.stopPropagation();
        });

        $(document).on('click', function () {
            notificationPanel.removeClass('is-open');
            notificationToggle.attr('aria-expanded', 'false');
        });
    });
</script>
@stack('scripts')
</body>
</html>
