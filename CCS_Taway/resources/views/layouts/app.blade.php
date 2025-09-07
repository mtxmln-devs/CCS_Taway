<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'LARAVEL')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ccs-logo {
            width: 200px;
            height: 50px;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        body::-webkit-scrollbar{
            display: none
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand me-5" href="/">
                <img src="{{ asset('images/logo.png') }}" 
                     alt="CCS Logo" 
                     class="ccs-logo">
            </a>
            
            <div class="navbar-nav">
                <a class="nav-link px-4 fs-5 @if(request()->is('/')) text-primary fw-bold @endif" href="/">Home</a>
                <a class="nav-link px-4 fs-5 @if(request()->is('about')) text-primary fw-bold @endif" href="/about">About</a>
                <a class="nav-link px-4 fs-5 @if(request()->is('contact')) text-primary fw-bold @endif" href="/contact">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 text-center">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>