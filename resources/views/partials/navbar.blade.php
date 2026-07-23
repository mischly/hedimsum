    <style>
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
            .avatar-circle {
                overflow: hidden;
            }
            .avatar-photo {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }
    </style>
<nav class="navbar-inner d-flex justify-content-between align-items-center px-3 py-2">
    <a href="{{ url('/') }}">
        <img src="{{ asset('images/logo.png') }}" class="logo-inner" alt="logo">
    </a>
    <div class="navbar-title">@yield('page-title')</div>
    <div class="top-right-icons d-flex align-items-center gap-2">
        <a href="{{ auth()->check() ? '#' : route('login') }}" class="avatar-circle">
            @auth
                @if (auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}" class="avatar-photo" alt="avatar">
                @else
                    <i class="bi bi-person-fill"></i>
                @endif
            @else
                <i class="bi bi-person-fill"></i>
            @endauth
        </a>
        <button class="hamburger-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuOffcanvas">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>


{{-- OFFCANVAS MENU (dipakai di semua halaman) --}}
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