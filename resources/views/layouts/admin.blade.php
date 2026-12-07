<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin HOLLOW.MARCH')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f3f5;
            color: #171717;
            font-family: Arial, sans-serif;
        }

        .admin-sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #0b0b0b;
            padding: 30px 18px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            color: #ff1689;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
            margin: 0 0 45px 5px;
        }

        .sidebar-label {
            color: #777;
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: bold;
            margin: 0 0 12px 12px;
        }

        .admin-sidebar a {
            display: flex;
            align-items: center;
            color: #bdbdbd;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .2s;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background: rgba(255, 22, 137, .13);
            color: #ff1689;
        }

        .admin-sidebar a.active {
            border-left: 3px solid #ff1689;
        }

        .admin-logout {
            margin-top: auto;
        }

        .admin-logout button {
            background: #ff1689;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
        }

        .admin-logout button:hover {
            background: #d90d70;
        }

        .admin-content {
            margin-left: 260px;
            padding: 38px;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .brand {
                margin-bottom: 25px;
            }

            .admin-logout {
                margin-top: 15px;
            }

            .admin-content {
                margin-left: 0;
                padding: 22px 16px;
            }
        }

        /* Tampilan ketika halaman dicetak */
        @media print {
            body {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <aside class="admin-sidebar">

        <h4 class="brand">HOLLOW.MARCH</h4>

        <p class="sidebar-label">MAIN MENU</p>

        <a href="{{ url('/admin/dashboard') }}"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('articles.index') }}"
           class="{{ request()->is('admin/articles*') ? 'active' : '' }}">
            Artikel
        </a>

        <a href="{{ route('company-profiles.index') }}"
           class="{{ request()->is('admin/company-profiles*') ? 'active' : '' }}">
            Profil Perusahaan
        </a>

        <a href="{{ route('products.index') }}"
           class="{{ request()->is('admin/products*') ? 'active' : '' }}">
            Produk
        </a>

        <a href="{{ route('galleries.index') }}"
           class="{{ request()->is('admin/galleries*') ? 'active' : '' }}">
            Galeri
        </a>

        <div class="admin-logout">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-100">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <main class="admin-content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'p') {
                e.preventDefault();
                e.stopImmediatePropagation();

                alert('Fitur cetak tidak tersedia.');
            }
        }, true);
    </script>

</body>
</html>
