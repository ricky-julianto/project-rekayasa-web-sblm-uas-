<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Hollow.March')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --hm-black: #0A0A0A;
            --hm-white: #FFFFFF;
            --hm-pink: #FF1689;
            --hm-gray: #F5F5F5;
        }

        body {
            background-color: var(--hm-white);
            color: var(--hm-black);
        }

        main {
            flex: 1;
            background-color: var(--hm-white);
        }

        .navbar {
            background-color: var(--hm-black) !important;
        }

        .navbar a {
            color: var(--hm-white) !important;
        }

        .navbar a:hover {
            color: var(--hm-pink) !important;
        }

        .card,
        .bg-white {
            background-color: var(--hm-white) !important;
        }

        /* NAVBAR */
        .hm-navbar {
            background: #0A0A0A !important;
            padding: 16px 0;
        }

        .hm-brand {
            color: #FFFFFF !important;
            font-size: 23px;
            letter-spacing: 1px;
        }

        .hm-brand span,
        .hm-footer h5 span {
            color: #FF1689;
        }

        .hm-nav-link {
            color: #FFFFFF !important;
            margin-left: 12px;
            transition: 0.3s;
        }

        .hm-nav-link:hover {
            color: #FF1689 !important;
        }

        .hm-admin-link {
            color: #FF1689 !important;
            margin-left: 12px;
            font-weight: 700;
        }

        .hm-admin-link:hover {
            color: #FFFFFF !important;
        }

        /* FOOTER */
        .hm-footer {
            background: #0A0A0A;
            color: #FFFFFF;
            padding: 35px 0 25px;
            margin-top: auto;
        }

        .hm-footer h5 {
            letter-spacing: 2px;
        }

        .hm-footer p {
            color: #CCCCCC;
            font-size: 14px;
        }

        .hm-footer small {
            color: #999999;
        }

        .hm-footer-line {
            width: 60px;
            height: 3px;
            background: #FF1689;
            margin: 20px auto;
        }

        /* PRINT */
        @media print {
            html,
            body {
                display: none !important;
                visibility: hidden !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    <header>
        @include('partials.header')
    </header>

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'p') {
                e.preventDefault();
                e.stopPropagation();

                alert('Fitur cetak tidak tersedia.');
            }
        }, true);
    </script>

</body>

</html>
