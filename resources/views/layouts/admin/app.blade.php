<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login WiFi</title>
    <meta name="description" content="Premium Bootstrap 5 Landing Page Template">
    <meta name="keywords" content="Saas, Software, multi-uses, HTML, Clean, Modern">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- Bootstrap -->
    <link href="{{ asset('assets/main/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <!-- Icons -->
    <link href="{{ asset('assets/main/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://unicons.iconscout.com/release/v3.0.6/css/line.css" rel="stylesheet">
    <!-- Main Css -->
    <link href="{{ asset('assets/main/css/style-dark.min.css') }}" rel="stylesheet" type="text/css" id="theme-opt">
    <link href="{{ asset('assets/main/css/colors/default.css') }}" rel="stylesheet" id="color-opt">
    @livewireStyles
</head>

<body>
    <div style="position: absolute;top: 6%;z-index: 1;left: 6.6%;">
        <a target="_blank" href="https://giradia.id/"><img src="{{ asset('assets/images/giradia_white.png') }}" style="width: 130px;"></a>
    </div>
    @yield('content')
    @livewireScripts
    <!-- Javascript -->
    <script src="{{ asset('assets/main/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Icons -->
    <script src="{{ asset('assets/main/js/feather.min.js') }}"></script>
    <!-- Main Js -->
    <script src="{{ asset('assets/main/js/plugins.init.js') }}"></script>
    <script src="{{ asset('assets/main/js/app.js') }}"></script>
</body>

</html>
