<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Project Bisnis</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">
    <img src="{{ asset('images/logo-alecya.png') }}" alt="Logo ALECYA">

    <span class="brand-text">
        ALECYA<span class="brand-blue">CREATIVE</span>
    </span>
</a>

   <nav>
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('portfolio') }}">Portofolio</a>
    <a href="{{ route('services') }}">Layanan</a>
    <a href="{{ route('order.create') }}">Pemesanan</a>

    <a href="{{ route('about') }}">Tentang Kami</a>
</nav>

    <a href="{{ route('order.create') }}" class="nav-button">
        Order Now ↗
    </a>
</header>

<main>
    @yield('content')
</main>

<footer>
    <h3>ALECYA CREATIVE</h3>
    <p>Creative ideas, meaningful designs.</p>
    <p>© {{ date('Y') }} Alecya Creative</p>
</footer>

</body>
</html>