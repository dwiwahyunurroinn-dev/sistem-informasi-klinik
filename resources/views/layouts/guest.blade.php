<!doctype html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') | Sistem Informasi Klinik</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        crossorigin="anonymous"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous"
    >
    <link rel="stylesheet" href="{{ asset('adminLte/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/klinik.css') }}">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            border: 1px solid #dee2e6;
            border-radius: 6px;
        }

        .login-title {
            font-weight: 600;
            color: #212529;
        }
    </style>
</head>

<body class="bg-body-tertiary">
    <main class="login-box">
        @yield('content')
    </main>

    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"
    ></script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous"
    ></script>
    <script src="{{ asset('adminLte/js/adminlte.min.js') }}"></script>
</body>
</html>
