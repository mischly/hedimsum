<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>He Dimsum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            max-width: 480px;
            margin: 0 auto;
            background: #fff;
        }

            .navbar-inner {
        background: #F5A623;
    }
    .logo-inner {
        width: 42px;
        height: 42px;
    }
    .navbar-title {
        color: #D0021B;
        font-weight: 800;
        font-size: 15px;
        letter-spacing: 1px;
    }
    .avatar-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-size: 16px;
        text-decoration: none;
    }
    .hamburger-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #D0021B;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 16px;
    }

    /* OFFCANVAS MENU */
        .offcanvas-custom {
            width: 100%;
            background: #fff;
        }
        .offcanvas-custom .offcanvas-header {
            border-bottom: none;
            padding: 16px;
        }
        .offcanvas-custom .btn-close-custom {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #D0021B;
            background: #fff;
            color: #D0021B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            opacity: 1;
        }
        .offcanvas-custom .offcanvas-body {
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            background-image: url('{{ asset("images/pattern-bg.png") }}');
            background-repeat: repeat;
            background-size: 45%
        }
        .menu-btn {
            background: #D0021B;
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 16px;
            font-weight: 700;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        .menu-btn.btn-signin {
            font-weight: 600;
            font-size: 14px;
            padding: 12px;
        }

        /* HERO */
        .hero-wrapper {
            position: relative;
        }
        .hero-wrapper img.hero-bg {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }
        .hero-topbar {
            position: absolute;
            top: 16px;
            left: 16px;
            right: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 3;
        }
        .logo-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.25);
            font-size: 10px;
            font-weight: 800;
            color: #D0021B;
            text-align: center;
            line-height: 1.1;
        }
        .top-right-icons {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            color: #999;
            font-size: 18px;
        }
        .hamburger-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #F5A623;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
        }
        .hero-text {
            position: absolute;
            bottom: 80px;
            right: 50px;
            z-index: 3;
            color: #fff;
        }
        .hero-text h1 {
            font-weight: 800;
            font-size: 34px;
            line-height: 1.1;
            margin: 0;
            text-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }
        .hero-text p {
            font-weight: 600;
            font-size: 14px;
            margin-top: 6px;
            text-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }
        .hero-shadow {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.15), rgba(0,0,0,0.55));
            z-index: 2;
        }

        /* CERITA SECTION */
        .cerita-section {
            padding: 32px 16px 16px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .cerita-img {
            width: 40%;
            margin-top: 40px;
            border-radius: 8px;
            object-fit: cover;
        }
        .cerita-content h2 {
            color: #D0021B;
            font-weight: 800;
            font-size: 15px;
            line-height: 1.25;
            margin-bottom: 10px;
        }
        .cerita-content p {
            font-size: 10px;
            color: #444;
            line-height: 1.5;
        }

        /* BEST MENU BANNER */
        .section-banner {
            background: #F5A623;
            color: #fff;
            text-align: center;
            font-weight: 700;
            font-size: 20px;
            padding: 12px 0;
            margin-top: 8px;
            position: relative;
        }
        .section-banner::before,
        .section-banner::after {
            content: "";
            display: inline-block;
            width: 60px;
            height: 2px;
            background: #fff;
            vertical-align: middle;
            margin: 0 10px;
        }

        .logo-dimsum {
            width: 46px;
            height: 46px;
        }

        /* BEST MENU GRID */
        .menu-grid-wrapper {
            border: 1px solid #F5A623;
            padding: 16px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .menu-grid img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* CTA SECTION */
        .cta-section {
            background: #F5A623;
            text-align: center;
            padding: 28px 20px 32px;
        }
        .cta-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }
        .cta-section h5 {
            font-weight: 700;
            color: #1a1a1a;
            font-size: 17px;
            margin-bottom: 2px;
        }
        .cta-section h5.highlight {
            color: #D0021B;
        }
        .cta-section p {
            font-size: 12.5px;
            color: #1a1a1a;
            margin: 12px 0 18px;
            line-height: 1.5;
        }
        .btn-cta-red {
            background: #D0021B;
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 10px 22px;
            font-weight: 700;
            font-size: 13px;
        }
        .cta-or {
            font-weight: 600;
            font-size: 13px;
            color: #1a1a1a;
        }

        /* TESTIMONI SECTION */
        .testimoni-title {
            text-align: center;
            font-weight: 800;
            font-size: 20px;
            color: #1a1a1a;
            padding: 24px 16px 16px;
        }
        .testimoni-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 0 16px 24px;
        }
        .testimoni-card {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .testimoni-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .testimoni-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }
        .testimoni-name {
            font-weight: 700;
            font-size: 12.5px;
            color: #1a1a1a;
        }
        .testimoni-stars {
            color: #F5A623;
            font-size: 10px;
        }
        .testimoni-date {
            font-size: 9px;
            color: #888;
        }
        .testimoni-comment {
            font-size: 10.5px;
            color: #444;
            line-height: 1.5;
        }
        .pesanSekarang {
            text-decoration: none;
            color: white;
        }
    </style>
    @yield('styles')
</head>
<body>

    @yield('content')
    {{-- HERO --}}
    <div class="hero-wrapper">
        <img src="{{ asset('images/hero.jpg') }}" class="hero-bg" alt="He Dimsum">
        <div class="hero-shadow"></div>

        <div class="hero-topbar">
            <a href="/">
                <img src="{{ asset('images/logo.png') }}" class="logo-dimsum" alt="logo">
            </a>
            <div class="top-right-icons">
                <div class="avatar-circle">
                    <i class="bi bi-person-fill"></i>
                </div>
                <button class="hamburger-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuOffcanvas">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        <div class="hero-text">
            <h1>He!<br>Dimsum</h1>
            <p>Enaknya Nyapa Duluan</p>
        </div>
    </div>
    {{-- OFFCANVAS --}}
    <div class="offcanvas offcanvas-end offcanvas-custom" tabindex="-1" id="menuOffcanvas">
        <div class="offcanvas-header">
            <button type="button" class="btn-close-custom" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="menu-btn btn-signin w-100">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="menu-btn btn-signin">Sign In</a>
            @endauth
            <a href="{{ url('/') }}" class="menu-btn">Home</a>
            <a href="{{ route('menu.index') }}" class="menu-btn">Menu</a>
            <a href="{{ route('about') }}" class="menu-btn">About Us</a>
        </div>
    </div>

    {{-- CERITA DIBALIK SETIAP GIGITAN --}}
    <div class="cerita-section">
        <img src="{{ asset('images/cerita.png') }}" class="cerita-img" alt="Cerita Dimsum">
        <div class="cerita-content">
            <h2>Cerita Dibalik<br>Setiap Gigitan</h2>
            <p>
                Dalam bahasa Mandarin, Dimsum atau Dian Xin (点心) secara harfiah berarti "menyentuh hati". Nama ini bukan tanpa alasan. Setiap potong dimsum dibuat dengan ketelitian tinggi, sebuah keahlian tangan yang memadukan rasa dan estetika.
            </p>
            <p>
                Kami percaya bahwa makanan bukan hanya soal rasa, tapi tentang bagaimana ia bisa memberikan kenyamanan. Itulah mengapa kami menjaga tradisi ini: menyajikan kelembutan di setiap kulitnya dan kelezatan di setiap isinya, khusus untuk menyentuh hati Anda.
            </p>
        </div>
    </div>

    {{-- BEST MENU BANNER --}}
    <div class="section-banner">
        Best Menu
    </div>

    {{-- BEST MENU GRID --}}
    <div class="menu-grid-wrapper">
        <div class="menu-grid">
           @foreach ($bestMenus as $item)
                <img src="{{ asset('images/'.$item->image) }}" alt="{{ $item->name }}">
           @endforeach
        </div>
    </div>

    {{-- CTA SECTION --}}
    <div class="cta-section">
        <div class="cta-icon">⏱️</div>
        <h5>Kami Pastikan</h5>
        <h5 class="highlight">Pesanan Sampai</h5>
        <h5 class="highlight">Tepat Waktu!</h5>
        <p>
            Buat nemenin meeting, lembur malam, atau pas kamu lagi butuh tenaga tambahan. Kasih tahu kami, dan kami siap meluncur ke tempatmu!
        </p>
        <div class="d-flex justify-content-center align-items-center gap-3">
            <button class="btn-cta-red"><a href="{{ route('menu.index') }}" class="pesanSekarang">Pesan Sekarang</a></button>
            <span class="cta-or">Atau</span>
            <button class="btn-cta-red"><a href="{{ route('about') }}" class="pesanSekarang">Hubungi Kami!  </a></button>
        </div>
    </div>

        {{-- TESTIMONI --}}
    <div class="testimoni-title">Bagaimana kata pelanggan?</div>
    <div class="testimoni-grid">
        @foreach ($testimonials ?? [] as $t)
            <div class="testimoni-card">
                <div class="testimoni-header">
                    <img src="{{ asset('images/'.$t->avatar) }}" class="testimoni-avatar" alt="{{ $t->name }}">
                    <div>
                        <div class="testimoni-name">{{ $t->name }}</div>
                        <div class="testimoni-stars">
                            @for ($i = 0; $i < $t->rating; $i++) ⭐ @endfor
                        </div>
                        <div class="testimoni-date">{{ \Carbon\Carbon::parse($t->created_at)->format('d/m/Y') }} via Google</div>
                    </div>
                </div>
                <div class="testimoni-comment">{{ $t->comment }}</div>
            </div>
        @endforeach
    </div>
    @include('partials.footer')

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>