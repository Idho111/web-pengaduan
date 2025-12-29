<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Mahasiswa FTI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #6a0dad;
            --bg-color: #0f0f1a;
            --card-bg: #1e1e2f;
            --text-color: #ffffff;
            --text-muted: #a0a0b0;
            --accent: #b15eff;
        }

        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #050510;
            margin: 0;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            color: var(--text-color);
        }

        /* --- TAMPILAN DEFAULT (HP / MOBILE) --- */
        #app-container {
            width: 100%;
            max-width: 480px;
            background-color: var(--bg-color);
            position: relative;
            min-height: 100vh;

            /* PERBAIKAN DISINI UNTUK HP */
            padding-top: 50px;
            /* <--- Jarak aman dari atas HP (Baterai/Sinyal) */
            padding-bottom: 90px;
            /* Jarak bawah untuk Navbar */

            overflow-x: hidden;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
            margin: 0 auto;
        }

        .page {
            padding: 20px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Komponen Umum */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            font-size: 1.5rem;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .input-group input,
        .input-group select,
        .input-group textarea {
            width: 100%;
            padding: 12px;
            background: #2a2a3d;
            border: 1px solid #3f3f5f;
            border-radius: 8px;
            color: white;
            outline: none;
            font-size: 0.95rem;
        }

        .input-readonly {
            background-color: #151525 !important;
            border: 1px solid #2d2d44 !important;
            color: #666 !important;
            cursor: not-allowed;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #6a0dad, #9d4edd);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.2s;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid #2d2d44;
            transition: 0.2s;
            display: block;
        }

        .card:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .card-title {
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 1.15rem;
            color: white;
        }

        .card-desc {
            font-size: 0.95rem;
            color: #ddd;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .card-footer {
            margin-top: 10px;
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Navbar Mobile */
        .navbar {
            position: fixed;
            bottom: 0;
            width: 100%;
            max-width: 480px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #151525;
            display: flex;
            justify-content: space-around;
            padding: 15px 0;
            border-top: 1px solid #2d2d44;
            z-index: 100;
            backdrop-filter: blur(10px);
        }

        .nav-item {
            color: var(--text-muted);
            font-size: 1.3rem;
            cursor: pointer;
            text-align: center;
            width: 33.3%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .nav-item:hover,
        .nav-item.active {
            color: var(--accent);
        }

        .nav-add-btn {
            background: var(--primary-color);
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: -40px;
            box-shadow: 0 4px 15px rgba(106, 13, 173, 0.6);
            font-size: 1.5rem;
            transition: 0.2s;
        }

        /* Tabs & Timeline */
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            overflow-x: auto;
            padding-bottom: 5px;
        }

        .tab-btn {
            background: #2a2a3d;
            border: 1px solid #3f3f5f;
            padding: 8px 20px;
            border-radius: 20px;
            color: var(--text-muted);
            white-space: nowrap;
            cursor: pointer;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .tab-btn:hover,
        .tab-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .timeline {
            margin-top: 30px;
            position: relative;
            padding-left: 25px;
            border-left: 2px solid #3f3f5f;
        }

        .timeline-item {
            margin-bottom: 30px;
            position: relative;
            padding-left: 20px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -31px;
            top: 2px;
            width: 10px;
            height: 10px;
            background: var(--accent);
            border-radius: 50%;
            border: 4px solid var(--bg-color);
        }

        .timeline-date {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .timeline-status {
            font-weight: bold;
            font-size: 1.05rem;
            color: white;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .status-new {
            background: #333;
            color: #fff;
        }

        .status-approved {
            background: #005f73;
            color: #fff;
        }

        .status-process {
            background: #ae2012;
            color: #fff;
        }

        .status-done {
            background: #2a9d8f;
            color: #fff;
        }


        /* --- TAMPILAN LAPTOP / DESKTOP --- */
        @media (min-width: 768px) {
            #app-container {
                max-width: 100%;
                padding: 0 50px;
                padding-bottom: 120px;

                /* PERBAIKAN DISINI UNTUK LAPTOP */
                padding-top: 20px;
                /* Di Laptop tetap sedikit saja agar tidak turun banget */
            }

            .navbar {
                max-width: 100%;
                border-radius: 20px 20px 0 0;
                padding-bottom: 20px;
            }

            /* 1. LAYOUT GRID (Beranda) */
            .grid-layout {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
                gap: 20px;
                max-width: 1200px;
                margin: 0 auto;
            }

            .grid-layout .header,
            .grid-layout .tabs,
            .grid-layout .timeline-box {
                grid-column: 1 / -1;
            }

            /* 2. LAYOUT FORMULIR (Detail, Create, Profile) */
            .form-layout {
                max-width: 700px;
                margin: 0 auto;
                background: #151525;
                padding: 40px;
                border-radius: 16px;
                border: 1px solid #2d2d44;
            }

            .header h2 {
                font-size: 2.5rem;
            }

            /* 3. LAYOUT AUTH (Login & Register) */
            .auth-container {
                display: flex;
                justify-content: center;
                align-items: flex-start;
                /* Posisi Laptop: Mulai dari atas */
                padding-top: 80px;
                min-height: 100vh;
            }

            .auth-box {
                width: 450px;
                background: #1e1e2f;
                padding: 40px;
                border-radius: 16px;
                border: 1px solid #2d2d44;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            }
        }
    </style>
</head>

<body>
    <div id="app-container">
        @yield('content')

        @if (!Request::is('/') && !Request::is('register') && !Request::is('admin*'))
            <div class="navbar">
                <a href="{{ route('home') }}" class="nav-item {{ Request::routeIs('home') ? 'active' : '' }}"
                    title="Beranda">
                    <i class="fas fa-home"></i>
                </a>
                <a href="{{ route('create') }}" class="nav-item" title="Buat Pengaduan">
                    <div class="nav-add-btn"><i class="fas fa-plus"></i></div>
                </a>
                <a href="{{ route('track') }}" class="nav-item {{ Request::routeIs('track') ? 'active' : '' }}"
                    title="Pelacakan">
                    <i class="fas fa-clipboard-list"></i>
                </a>
            </div>
        @endif
    </div>
</body>

</html>
