<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin ALECYA')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            color: #20211e;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 245px;
            flex-shrink: 0;
            background: #20211e;
            color: white;
            padding: 30px 20px;
        }

        .admin-logo {
            font-size: 27px;
            font-weight: bold;
        }

        .admin-subtitle {
            color: #6ab5e0;
            font-size: 11px;
            letter-spacing: 3px;
            margin-top: 5px;
        }

        .admin-menu-title {
            color: #929b9f;
            font-size: 11px;
            margin: 45px 0 12px;
        }

        .admin-sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background: #6ab5e0;
            color: #20211e;
        }

        .admin-sidebar form {
            margin-top: 30px;
        }

        .admin-logout {
            width: 100%;
            padding: 12px;
            border: 1px solid #69716c;
            border-radius: 7px;
            background: transparent;
            color: white;
            cursor: pointer;
            text-align: left;
        }

        .admin-logout:hover {
            background: #383d38;
        }

        .admin-content {
            flex: 1;
            min-width: 0;
        }

        .admin-topbar {
            min-height: 75px;
            padding: 20px 35px;
            background: white;
            border-bottom: 1px solid #e5ebef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-topbar strong {
            font-size: 14px;
        }

        .admin-page {
            padding: 35px;
        }

        @media(max-width: 700px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
            }

            .admin-menu-title {
                margin-top: 25px;
            }

            .admin-topbar {
                padding: 18px;
            }

            .admin-page {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-logo">ALECYA CREATIVE</div>
        <div class="admin-subtitle">ADMIN PANEL</div>

        <p class="admin-menu-title">MENU UTAMA</p>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout">
                Keluar dari Admin
            </button>
        </form>
    </aside>

    <div class="admin-content">

        <header class="admin-topbar">
            <strong>@yield('page-heading', 'Dashboard Admin')</strong>
            <span>Administrator ALECYA</span>
        </header>

        <main class="admin-page">
            @yield('content')
        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
